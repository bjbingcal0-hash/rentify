<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Car, CarDocument};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DocumentController extends Controller
{
    public function index()
    {
        return view('admin.documents.index', [
            'docs' => CarDocument::with('car')->orderBy('expires_on')->paginate(20),
            'cars' => Car::orderBy('make')->orderBy('model')->get(), 'attention' => CarDocument::attention(30),
        ]);
    }

    public function store(Request $r)
    {
        $d = $r->validate(['car_id' => 'required|exists:cars,id', 'type' => ['required', Rule::in(CarDocument::TYPES)],
            'number' => 'nullable|string|max:80', 'expires_on' => 'required|date', 'notes' => 'nullable|string|max:250']);
        $doc = CarDocument::create($d);
        ActivityLog::record('document.added', "{$doc->type} for car #{$doc->car_id}, expires {$doc->expires_on->toDateString()}", $doc);
        return back()->with('ok', 'Document added.');
    }

    public function destroy(CarDocument $document)
    {
        ActivityLog::record('document.deleted', "Deleted {$document->type} for car #{$document->car_id}");
        $document->delete();
        return back()->with('ok', 'Document deleted.');
    }
}
