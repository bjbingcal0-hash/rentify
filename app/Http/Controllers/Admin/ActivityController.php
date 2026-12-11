<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, User};
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function __invoke(Request $r)
    {
        $logs = ActivityLog::with('user')->when($r->user_id, fn ($q, $u) => $q->where('user_id', $u))
            ->latest()->paginate(30)->withQueryString();
        return view('admin.activity', ['logs' => $logs, 'users' => User::where('is_admin', true)->orderBy('name')->get()]);
    }
}
