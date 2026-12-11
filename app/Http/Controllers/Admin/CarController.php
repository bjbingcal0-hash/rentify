<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Car};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CarController extends Controller
{
    public function index(Request $r)
    {
        $cars = Car::withCount('bookings')
            ->when($r->q, fn ($q, $s) => $q->where('make', 'like', "%$s%")->orWhere('model', 'like', "%$s%")->orWhere('plate_number', 'like', "%$s%"))
            ->orderBy('make')->orderBy('model')->paginate(15)->withQueryString();
        return view('admin.cars.index', compact('cars'));
    }

    public function create() { return view('admin.cars.form', ['car' => new Car(['status' => 'available', 'seats' => 5])]); }

    public function store(Request $r)
    {
        $car = Car::create($this->data($r));
        ActivityLog::record('car.created', "Added {$car->name}", $car);
        return redirect()->route('admin.cars.index')->with('ok', "{$car->name} added.");
    }

    public function edit(Car $car) { return view('admin.cars.form', compact('car')); }

    public function update(Request $r, Car $car)
    {
        $car->update($this->data($r, $car));
        ActivityLog::record('car.updated', "Updated {$car->name} ({$car->status})", $car);
        return redirect()->route('admin.cars.index')->with('ok', "{$car->name} updated.");
    }

    public function destroy(Car $car)
    {
        if ($car->bookings()->exists()) {
            return back()->withErrors(['delete' => "{$car->name} has booking history, so it can't be deleted. Set it to maintenance instead."]);
        }
        $this->removeImage($car);
        ActivityLog::record('car.deleted', "Deleted {$car->name}");
        $car->delete();
        return back()->with('ok', 'Car deleted.');
    }

    private function data(Request $r, ?Car $car = null): array
    {
        $v = $r->validate([
            'make' => 'required|string|max:60', 'model' => 'required|string|max:80',
            'year' => 'required|integer|min:1990|max:'.(now()->year + 1),
            'category' => ['required', Rule::in(Car::CATEGORIES)],
            'transmission' => ['required', Rule::in(['Automatic', 'Manual'])],
            'fuel' => ['required', Rule::in(['Gasoline', 'Diesel', 'Electric', 'Hybrid'])],
            'seats' => 'required|integer|min:1|max:20', 'color' => 'nullable|string|max:40',
            'plate_number' => ['required', 'string', 'max:20', Rule::unique('cars')->ignore($car)],
            'daily_rate' => 'required|numeric|min:0|max:1000000',
            'status' => ['required', Rule::in(['available', 'maintenance'])],
            'description' => 'nullable|string|max:2000',
            'image' => 'nullable|image|max:4096', 'image_url' => 'nullable|url|max:500',
        ]);

        unset($v['image'], $v['image_url']);
        if ($r->hasFile('image')) {
            if ($car) $this->removeImage($car);
            $v['image_path'] = $r->file('image')->store('cars', 'public');
        } elseif ($r->filled('image_url')) {
            if ($car) $this->removeImage($car);
            $v['image_path'] = $r->input('image_url');
        }
        return $v;
    }

    private function removeImage(Car $car): void
    {
        if ($car->image_path && ! str_starts_with($car->image_path, 'http')) {
            Storage::disk('public')->delete($car->image_path);
        }
    }
}
