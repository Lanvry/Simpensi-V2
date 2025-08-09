<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LetterIncomingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $letters = Letter::where('jenis', 'incoming')
                ->when(Auth::user()->role !== 'admin', function ($query) {
                    $query->where('penerima', Auth::user()->bidang);
                })
                ->get();

        return view('letters.incoming.index', compact('letters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('letters.incoming.create', [
            'classifications' => \App\Models\Classification::all(),
            'bidangs' => \App\Models\Bidang::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'jenis_surat' => 'required|string',
            'pengirim' => 'required|string|max:255',
            'penerima' => 'required|string|max:255',
            'nomor_surat' => 'required|string|max:100|unique:letters,nomor_surat',
            'tanggal_surat' => 'required|date',
            'tanggal_terima' => 'required|date|after_or_equal:tanggal_surat',
            'kode_klasifikasi' => 'required|string|max:20',
            'keterangan' => 'nullable|string',
            'lampiran' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);



        try {
            // Proses upload file jika ada
            $filePath = null;
            if ($request->hasFile('lampiran')) {
                $file = $request->file('lampiran');
                $fileName = Str::random(20) . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('surat_masuk', $fileName, 'public');
            }

            // Simpan data surat
            $letter = Letter::create([
                'jenis_surat' => $validated['jenis_surat'],
                'pengirim' => $validated['pengirim'],
                'penerima' => $validated['penerima'],
                'nomor_surat' => $validated['nomor_surat'],
                'tanggal_surat' => $validated['tanggal_surat'],
                'tanggal_terima' => $validated['tanggal_terima'],
                'jenis' => 'incoming',
                'klasifikasi_kode' => $validated['kode_klasifikasi'],
                'keterangan' => $validated['keterangan'],
                'lampiran' => $filePath
            ]);

            return redirect()->route('incoming.index')
                ->with([
                    'message' => 'Surat masuk berhasil ditambahkan',
                    'icon' => 'success'
                ]);
        } catch (\Exception $e) {
            // Hapus file jika sebelumnya sempat di-upload
            if (isset($filePath)) {
                Storage::disk('public')->delete($filePath);
            }

            return back()->withInput()
                ->with([
                    'message' => 'Gagal menambahkan surat masuk: ' . $e->getMessage(),
                    'icon' => 'error'
                ]);
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $letter = Letter::findOrFail($id);
        if ($letter->jenis != 'incoming') {
            return redirect()->route('incoming.index')
                ->with([
                    'message' => 'Surat tidak ditemukan',
                    'icon' => 'error'
                ]);
        }

        return view('letters.incoming.show', [
            'letter' => $letter,
            'classifications' => \App\Models\Classification::all(),
            'bidangs' => \App\Models\Bidang::all(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $letter = Letter::findOrFail($id);
        if ($letter->jenis != 'incoming') {
            return redirect()->route('incoming.index')
                ->with([
                    'message' => 'Surat tidak ditemukan',
                    'icon' => 'error'
                ]);
        }

        return view('letters.incoming.edit', [
            'letter' => $letter,
            'classifications' => \App\Models\Classification::all(),
            'bidangs' => \App\Models\Bidang::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Letter $incoming)
    {
        $validated = $request->validate([
            'pengirim' => 'required|string|max:255',
            'penerima' => 'required|string|max:255',
            'nomor_surat' => [
                'required',
                'string',
                'max:100',
                Rule::unique('letters', 'nomor_surat')->ignore($incoming->id)
            ],
            'tanggal_surat' => 'required|date',
            'tanggal_terima' => 'required|date|after_or_equal:tanggal_surat',
            'kode_klasifikasi' => 'required|string|max:20',
            'keterangan' => 'nullable|string',
            'lampiran' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'delete_lampiran' => 'sometimes|boolean'
        ]);

        try {
            // Hapus lampiran jika diminta
            if ($request->delete_lampiran && $incoming->lampiran) {
                Storage::disk('public')->delete($incoming->lampiran);
                $validated['lampiran'] = null;
            }

            // Upload lampiran baru jika ada
            if ($request->hasFile('lampiran')) {
                if ($incoming->lampiran) {
                    Storage::disk('public')->delete($incoming->lampiran);
                }

                $file = $request->file('lampiran');
                $fileName = Str::random(20) . '.' . $file->getClientOriginalExtension();
                $validated['lampiran'] = $file->storeAs('surat_masuk', $fileName, 'public');
            }

            $incoming->update($validated);

            return redirect()->route('incoming.index')->with([
                'message' => 'Surat masuk berhasil diperbarui',
                'icon' => 'success'
            ]);
        } catch (\Exception $e) {
            return back()->withInput()->with([
                'message' => 'Gagal memperbarui surat masuk: ' . $e->getMessage(),
                'icon' => 'error'
            ]);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $letter = Letter::findOrFail($id);
        if ($letter->jenis != 'incoming') {
            return redirect()->route('incoming.index')
                ->with([
                    'message' => 'Surat tidak ditemukan',
                    'icon' => 'error'
                ]);
        }

        try {
            // Hapus lampiran jika ada
            if ($letter->lampiran) {
                Storage::disk('public')->delete($letter->lampiran);
            }

            $letter->delete();

            return redirect()->route('incoming.index')->with([
                'message' => 'Surat masuk berhasil dihapus',
                'icon' => 'success'
            ]);
        } catch (\Exception $e) {
            return redirect()->route('incoming.index')->with([
                'message' => 'Gagal menghapus surat masuk: ' . $e->getMessage(),
                'icon' => 'error'
            ]);
        }
    }
}
