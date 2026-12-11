<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, User};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index() { return view('admin.staff.index', ['users' => User::where('is_admin', true)->orderBy('name')->get()]); }

    public function store(Request $r)
    {
        $d = $r->validate(['name' => 'required|string|max:120', 'email' => 'required|email|max:160|unique:users,email',
            'password' => 'required|string|min:8|max:100', 'role' => ['required', Rule::in(['admin', 'staff'])]]);
        $u = User::create($d + ['is_admin' => true]);
        ActivityLog::record('staff.created', "Created {$u->role} account for {$u->email}", $u);
        return back()->with('ok', "Account created for {$u->email}.");
    }

    public function update(Request $r, User $staff)
    {
        $d = $r->validate(['role' => ['required', Rule::in(['admin', 'staff'])], 'password' => 'nullable|string|min:8|max:100']);
        if ($staff->id === $r->user()->id && $d['role'] !== 'admin') {
            return back()->withErrors(['role' => "You can't remove your own admin role."]);
        }
        $staff->role = $d['role'];
        if (filled($d['password'] ?? null)) $staff->password = $d['password'];
        $staff->save();
        ActivityLog::record('staff.updated', "Updated {$staff->email} (role {$staff->role}".(filled($d['password'] ?? null) ? ', password reset' : '').')', $staff);
        return back()->with('ok', 'Account updated.');
    }

    public function destroy(Request $r, User $staff)
    {
        if ($staff->id === $r->user()->id) return back()->withErrors(['role' => "You can't delete your own account."]);
        ActivityLog::record('staff.deleted', "Deleted account {$staff->email}");
        $staff->delete();
        return back()->with('ok', 'Account deleted.');
    }
}
