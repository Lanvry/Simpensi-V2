<?php

namespace App\Http\Controllers;

use App\Models\StatusSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StatusSuratController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }
        $letterstatus = StatusSurat::all();
        return view('StatusSurat.index', compact('letterstatus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }
        return view('StatusSurat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }
        $request->validate([
            'nama_status' => 'required|string|max:255',
        ]);

        StatusSurat::create([
            'nama_status' => $request->nama_status,
        ]);

        return redirect()->route('statussurat.index')->with([
            'message' => 'Data berhasil disimpan!',
            'icon' => 'success'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }
        $letterstatus = StatusSurat::findOrFail($id);
        return view('StatusSurat.edit', compact('letterstatus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }

        $request->validate([
            'nama_status' => 'required|string|max:255',
        ]);

        $letterstatus = StatusSurat::findOrFail($id);
        $letterstatus->update([
            'nama_status' => $request->nama_status,
        ]);

        return redirect()->route('statussurat.index')->with([
            'message' => 'Data berhasil diperbarui!',
            'icon' => 'success'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }
        $letterstatus = StatusSurat::findOrFail($id);
        $letterstatus->delete();

        return redirect()->route('statussurat.index')->with([
            'message' => 'Data berhasil dihapus!',
            'icon' => 'success'
        ]);
    }
}
