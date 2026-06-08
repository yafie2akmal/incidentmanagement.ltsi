<?php

namespace App\Http\Controllers;

use App\Models\KnownError;
use Illuminate\Http\Request;

class KnownErrorController extends Controller
{
    public function index(Request $request)
    {
        $query = KnownError::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('error_code', 'like', "%{$request->search}%");
            });
        }

        $knownErrors = $query->latest()->paginate(10);

        return view('known_errors.index', compact('knownErrors'));
    }

    public function create()
    {
        return view('known_errors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',    // TAMBAHAN BARU
            'subcategory' => 'required|string', // TAMBAHAN BARU
            'root_cause' => 'nullable|string',
            'workaround' => 'nullable|string',
            'resolution' => 'nullable|string',
            'impact' => 'required|string',
            'status' => 'required|string',
        ]);

        $data['error_code'] = KnownError::generateErrorCode();

        KnownError::create($data);

        return redirect()->route('known-errors.index')
            ->with('success', 'Known Error berhasil dibuat');
    }

    public function show(KnownError $knownError)
    {
        return view('known_errors.show', compact('knownError'));
    }

    public function edit(KnownError $knownError)
    {
        return view('known_errors.edit', compact('knownError'));
    }

    public function update(Request $request, KnownError $knownError)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',    // TAMBAHAN BARU
            'subcategory' => 'required|string', // TAMBAHAN BARU
            'root_cause' => 'nullable|string',
            'workaround' => 'nullable|string',
            'resolution' => 'nullable|string',
            'impact' => 'required|string',
            'status' => 'required|string',
        ]);

        $knownError->update($data);

        return redirect()->route('known-errors.index')
            ->with('success', 'Known Error berhasil diupdate');
    }

    public function destroy(KnownError $knownError)
    {
        $knownError->delete();

        return back()->with('success', 'Known Error berhasil dihapus');
    }
}