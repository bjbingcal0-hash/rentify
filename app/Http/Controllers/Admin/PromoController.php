<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, PromoCode};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PromoController extends Controller
{
    public function index() { return view('admin.promos.index', ['promos' => PromoCode::orderByDesc('id')->get()]); }

    public function store(Request $r)
    {
        $r->merge(['code' => strtoupper(trim((string) $r->input('code')))]);
        $d = $r->validate([
            'code' => ['required', 'alpha_dash', 'max:30', Rule::unique('promo_codes', 'code')],
            'type' => ['required', Rule::in(['percent', 'fixed'])],
            'value' => 'required|numeric|min:0.01|max:1000000',
            'valid_from' => 'nullable|date', 'valid_until' => 'nullable|date|after_or_equal:valid_from', 'max_uses' => 'nullable|integer|min:1',
        ]);
        if ($d['type'] === 'percent' && $d['value'] > 100) return back()->withInput()->withErrors(['value' => 'A percent discount cannot be over 100.']);
        $p = PromoCode::create($d + ['active' => true]);
        ActivityLog::record('promo.created', "Promo {$p->code} created", $p);
        return back()->with('ok', "Promo code {$p->code} created.");
    }

    public function update(Request $r, PromoCode $promo)
    {
        $promo->update(['active' => $r->boolean('active')]);
        ActivityLog::record('promo.updated', "Promo {$promo->code} ".($promo->active ? 'activated' : 'deactivated'), $promo);
        return back()->with('ok', 'Promo updated.');
    }

    public function destroy(PromoCode $promo)
    {
        ActivityLog::record('promo.deleted', "Promo {$promo->code} deleted");
        $promo->delete();
        return back()->with('ok', 'Promo deleted.');
    }
}
