<?php
namespace App\Http\Controllers;

use App\Models\{ActivityLog, Booking, Car, Customer, Extra, PromoCode};
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    public function home()
    {
        $featured = Car::where('status', 'available')->inRandomOrder()->limit(6)->get();
        return view('home', ['featured' => $featured, 'categories' => Car::CATEGORIES]);
    }

    public function cars(Request $r)
    {
        $r->validate([
            'pickup' => 'nullable|required_with:return|date|after_or_equal:today',
            'return' => 'nullable|required_with:pickup|date|after:pickup',
            'category' => 'nullable|string|max:40',
            'q' => 'nullable|string|max:60',
        ]);

        $cars = Car::query()->where('status', 'available')
            ->when($r->category, fn ($q, $c) => $q->where('category', $c))
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('make', 'like', "%$s%")->orWhere('model', 'like', "%$s%")))
            ->when($r->pickup && $r->return, fn ($q) => $q->freeBetween($r->pickup, $r->return))
            ->orderBy('daily_rate')->paginate(9)->withQueryString();

        return view('cars.index', ['cars' => $cars, 'categories' => Car::CATEGORIES]);
    }

    public function show(Request $r, Car $car)
    {
        abort_if($car->status !== 'available', 404);
        return view('cars.show', [
            'car' => $car, 'pickup' => $r->query('pickup'), 'return' => $r->query('return'),
            'extras' => Extra::where('active', true)->orderBy('name')->get(),
        ]);
    }

    public function book(Request $r, Car $car)
    {
        $data = $r->validate([
            'pickup_date' => 'required|date|after_or_equal:today',
            'return_date' => 'required|date|after:pickup_date',
            'customer_name' => 'required|string|max:120',
            'customer_email' => 'required|email|max:160',
            'customer_phone' => 'required|string|max:40',
            'license_number' => 'required|string|max:60',
            'notes' => 'nullable|string|max:1000',
            'extras' => 'nullable|array', 'extras.*' => 'integer',
            'promo_code' => 'nullable|string|max:30',
        ]);

        return DB::transaction(function () use ($r, $car, $data) {
            $locked = Car::whereKey($car->id)->lockForUpdate()->firstOrFail();
            $free = Car::whereKey($car->id)->freeBetween($data['pickup_date'], $data['return_date'])->exists();
            if ($locked->status !== 'available' || ! $free) {
                return back()->withInput()->withErrors(['pickup_date' => 'This car is already booked for those dates. Try other dates or pick another car.']);
            }

            $email = strtolower($data['customer_email']);
            $customer = Customer::firstOrNew(['email' => $email]);
            if ($customer->is_blocked) {
                return back()->withInput()->withErrors(['customer_email' => "We can't accept online bookings for this email. Please contact us directly."]);
            }
            $customer->fill(['name' => $data['customer_name'], 'phone' => $data['customer_phone'], 'license_number' => $data['license_number']])->save();

            $days = max(1, (int) Carbon::parse($data['pickup_date'])->startOfDay()->diffInDays(Carbon::parse($data['return_date'])->startOfDay()));
            $base = $days * (float) $locked->daily_rate;

            // Extras are priced from the database, never from the form.
            $lines = []; $extrasAmount = 0.0;
            $catalog = Extra::where('active', true)->get()->keyBy('id');
            foreach (array_unique($data['extras'] ?? []) as $id) {
                if ($e = $catalog->get($id)) {
                    $amt = $e->per_day ? (float) $e->price * $days : (float) $e->price;
                    $lines[] = ['name' => $e->name, 'price' => (float) $e->price, 'per_day' => (bool) $e->per_day, 'amount' => $amt];
                    $extrasAmount += $amt;
                }
            }

            $discount = 0.0; $promoCode = null;
            if (filled($data['promo_code'] ?? null)) {
                $promo = PromoCode::where('code', strtoupper(trim($data['promo_code'])))->lockForUpdate()->first();
                if (! $promo || ! $promo->isUsable()) {
                    return back()->withInput()->withErrors(['promo_code' => 'That promo code is not valid.']);
                }
                $discount = $promo->discountFor($base);
                $promoCode = $promo->code;
                $promo->increment('uses');
            }

            $booking = $locked->bookings()->create([
                'reference' => strtoupper(Str::random(8)), 'customer_id' => $customer->id,
                'customer_name' => $data['customer_name'], 'customer_email' => $email,
                'customer_phone' => $data['customer_phone'], 'license_number' => $data['license_number'],
                'pickup_date' => $data['pickup_date'], 'return_date' => $data['return_date'], 'notes' => $data['notes'] ?? null,
                'days' => $days, 'base_amount' => $base, 'extras' => $lines ?: null, 'extras_amount' => $extrasAmount,
                'discount_amount' => $discount, 'promo_code' => $promoCode,
                'total' => $base + $extrasAmount - $discount, 'status' => 'pending',
            ]);

            return redirect()->route('booking.done', $booking->reference);
        });
    }

    public function confirmation(string $reference)
    {
        $booking = Booking::with('car')->where('reference', strtoupper($reference))->firstOrFail();
        return view('cars.done', compact('booking'));
    }
}
