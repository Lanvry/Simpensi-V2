<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Letter;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Classification;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LetterOutgoingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $letters = Letter::where('jenis', 'outgoing')
                ->when(Auth::user()->role !== 'admin', function ($query) {
                    $query->where('pengirim', Auth::user()->bidang);
                })
                ->get();

        return view('letters.outgoing.index', compact('letters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('letters.outgoing.create', [
            'bidangs' => Bidang::all(),
            'classifications' => Classification::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


        $validated = $request->validate([
            'pengirim' => 'required|string|max:255',
            'penerima' => 'required|string|max:255',
            'nomor_agenda' => 'required|string|max:255',
            'nomor_surat' => 'required|string|max:255',
            'tanggal_surat' => 'required|date',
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
                $filePath = $file->storeAs('surat_keluar', $fileName, 'public');
            }

            $letter = Letter::create([
                'pengirim' => $validated['pengirim'],
                'penerima' => $validated['penerima'],
                'nomor_agenda' => $validated['nomor_agenda'],
                'nomor_surat' => $validated['nomor_surat'],
                'tanggal_surat' => $validated['tanggal_surat'],
                'jenis' => 'outgoing',
                'klasifikasi_kode' => $validated['kode_klasifikasi'],
                'keterangan' => $validated['keterangan'] ?? null, // ✅ fix di sini
                'lampiran' => $filePath
            ]);


            return redirect()->route('outgoing.index')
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
        if ($letter->jenis != 'outgoing') {
            return redirect()->route('outgoing.index')
                ->with([
                    'message' => 'Surat tidak ditemukan',
                    'icon' => 'error'
                ]);
        }

        return view('letters.outgoing.show', [
            'letter' => $letter
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $letter = Letter::findOrFail($id);
        if ($letter->jenis != 'outgoing') {
            return redirect()->route('outgoing.index')
                ->with([
                    'message' => 'Surat tidak ditemukan',
                    'icon' => 'error'
                ]);
        }

        return view('letters.outgoing.edit', [
            'letter' => $letter,
            'bidangs' => Bidang::all(),
            'classifications' => Classification::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Letter $outgoing)
    {
        $validated = $request->validate([
            'pengirim' => 'required|string|max:255',
            'penerima' => 'required|string|max:255',
            'nomor_agenda' => [
                'required',
                'string',
                'max:100',
                Rule::unique('letters', 'nomor_agenda')->ignore($outgoing->id)
            ],
            'nomor_surat' => [
                'required',
                'string',
                'max:100',
                Rule::unique('letters', 'nomor_surat')->ignore($outgoing->id)
            ],
            'tanggal_surat' => 'required|date',
            'kode_klasifikasi' => 'required|string|max:20',
            'keterangan' => 'nullable|string',
            'lampiran' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'delete_lampiran' => 'sometimes|boolean'
        ]);

        try {
            // Hapus lampiran jika diminta
            if ($request->delete_lampiran && $outgoing->lampiran) {
                Storage::disk('public')->delete($outgoing->lampiran);
                $validated['lampiran'] = null;
            }

            // Upload lampiran baru jika ada
            if ($request->hasFile('lampiran')) {
                if ($outgoing->lampiran) {
                    Storage::disk('public')->delete($outgoing->lampiran);
                }

                $file = $request->file('lampiran');
                $fileName = Str::random(20) . '.' . $file->getClientOriginalExtension();
                $validated['lampiran'] = $file->storeAs('surat_keluar', $fileName, 'public');
            }

            $outgoing->update($validated);

            return redirect()->route('outgoing.index')->with([
                'message' => 'Surat keluar berhasil diperbarui',
                'icon' => 'success'
            ]);
        } catch (\Exception $e) {
            return back()->withInput()->with([
                'message' => 'Gagal memperbarui surat keluar: ' . $e->getMessage(),
                'icon' => 'error'
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $outgoing = Letter::findOrFail($id);
        if ($outgoing->jenis != 'outgoing') {
            return redirect()->route('outgoing.index')
                ->with([
                    'message' => 'Surat tidak ditemukan',
                    'icon' => 'error'
                ]);
        }

        // Hapus lampiran jika ada
        if ($outgoing->lampiran) {
            Storage::disk('public')->delete($outgoing->lampiran);
        }

        $outgoing->delete();

        return redirect()->route('outgoing.index')->with([
            'message' => 'Surat keluar berhasil dihapus',
            'icon' => 'success'
        ]);
    }
}
