<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Extra};
use Illuminate\Http\Request;

class ExtraController extends Controller
{
    public function index() { return view('admin.extras.index', ['extras' => Extra::orderBy('name')->get()]); }

    public function store(Request $r)
    {
        $d = $r->validate(['name' => 'required|string|max:80', 'price' => 'required|numeric|min:0|max:1000000']);
        $e = Extra::create($d + ['per_day' => $r->boolean('per_day'), 'active' => true]);
        ActivityLog::record('extra.created', "Extra {$e->name} added", $e);
        return back()->with('ok', 'Extra added.');
    }

    public function update(Request $r, Extra $extra)
    {
        $d = $r->validate(['name' => 'required|string|max:80', 'price' => 'required|numeric|min:0|max:1000000']);
        $extra->update($d + ['per_day' => $r->boolean('per_day'), 'active' => $r->boolean('active')]);
        ActivityLog::record('extra.updated', "Extra {$extra->name} updated", $extra);
        return back()->with('ok', 'Extra saved.');
    }

    public function destroy(Extra $extra)
    {
        ActivityLog::record('extra.deleted', "Extra {$extra->name} deleted");
        $extra->delete(); // past bookings keep their own copy of the extras they bought
        return back()->with('ok', 'Extra deleted.');
    }
}
