<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class BidangController extends Controller
{
    public function index()
    {
        $bidangs = Bidang::all();
        return view('bidang.index', compact('bidangs'));
    }

    public function show($id)
    {
        $bidang = Bidang::findOrFail($id);
        return response()->json($bidang);
    }

    public function store(Request $request)
    {
         if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }
        $request->validate([
            'nama_bidang' => 'required|string|max:255',
        ]);

        $bidang = Bidang::create([
            'nama_bidang' => $request->nama_bidang,
        ]);

        return redirect()->route('bidang.index')->with([
            'message' => 'Data berhasil disimpan!',
            'icon' => 'success'
        ]);
    }

    public function update(Request $request, $id)
    {
         if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }
        $request->validate([
            'nama_bidang' => 'required|string|max:255',
        ]);

        $bidang = Bidang::findOrFail($id);
        $bidang->update([
            'nama_bidang' => $request->nama_bidang,
        ]);

        return redirect()->route('bidang.index')->with([
            'message' => 'Data berhasil diperbarui!',
            'icon' => 'success'
        ]);
    }

    public function destroy($id)
    {
         if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }
        $bidang = Bidang::findOrFail($id);
        $bidang->delete();

        return redirect()->route('bidang.index')->with([
            'message' => 'Data berhasil dihapus!',
            'icon' => 'success'
        ]);
    }

    public function select(Request $request)
    {
        $bidangs = Bidang::all();
        return response()->json($bidangs);
    }

    public function create()
    {
         if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }
        return view('bidang.create');
    }

    public function edit($id)
    {
         if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }
        $bidang = Bidang::findOrFail($id);
        return view('bidang.edit', compact('bidang'));
    }
}
