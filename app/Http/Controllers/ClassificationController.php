<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classification;
use Illuminate\Support\Facades\Auth;

class ClassificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('Classification.index', [
            'classifications' => Classification::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }
        return view('Classification.create');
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
            'kode' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:500',
        ]);

        Classification::create([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('classification.index')->with([
            'message' => 'Data berhasil disimpan!',
            'icon' => 'success'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Classification $classification)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Classification $classification)
    {
         if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }
        $classification = Classification::findOrFail($classification->id);
        return view('Classification.edit', compact('classification'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Classification $classification)
    {
         if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }
        $request->validate([
            'kode' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $classification->update([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('classification.index')->with([
            'message' => 'Data berhasil diperbarui!',
            'icon' => 'success'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Classification $classification)
    {
         if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }
        $classification->delete();

        return redirect()->route('classification.index')->with([
            'message' => 'Data berhasil dihapus!',
            'icon' => 'success'
        ]);
    }
}
