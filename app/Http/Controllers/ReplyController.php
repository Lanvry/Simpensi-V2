<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Letter;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Classification;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ReplyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Letter $letter)
    {
        $responded = Letter::findOrFail($letter->id);
        $letters = Letter::where('id', $responded->responded)->firstOrFail();
        if ($letters->jenis != 'outgoing') {
            return redirect()->route('outgoing.index')
                ->with([
                    'message' => 'Surat tidak ditemukan',
                    'icon' => 'error'
                ]);
        }

        return view('letters.reply.show', [
            'letter' => $letters,
            'reply' => $responded,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Letter $letter)
    {
        // return response()->json([
        //     'letter' => $letter,
        // ])
        return view('letters.reply.create', [
            'letter' => $letter,
            'bidangs' => Bidang::all(),
            'classifications' => Classification::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Letter $letter)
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

            $letters = Letter::create([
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

            Letter::where('id', $letter->id)->update([
                'responded' => $letters->id,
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
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Letter $letter, Letter $reply)
    {
        $reply = Letter::findOrFail($reply->id);
        if ($reply->jenis != 'outgoing') {
            return redirect()->route('outgoing.index')
                ->with([
                    'message' => 'Surat tidak ditemukan',
                    'icon' => 'error'
                ]);
        }

        return view('letters.reply.edit', [
            'reply' => $reply,
            'letter' => $letter,
            'bidangs' => Bidang::all(),
            'classifications' => Classification::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Letter $reply)
    {
        $validated = $request->validate([
            'pengirim' => 'required|string|max:255',
            'penerima' => 'required|string|max:255',
            'nomor_agenda' => [
                'required',
                'string',
                'max:100',
                Rule::unique('letters', 'nomor_agenda')->ignore($reply->id)
            ],
            'nomor_surat' => [
                'required',
                'string',
                'max:100',
                Rule::unique('letters', 'nomor_surat')->ignore($reply->id)
            ],
            'tanggal_surat' => 'required|date',
            'kode_klasifikasi' => 'required|string|max:20',
            'keterangan' => 'nullable|string',
            'lampiran' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'delete_lampiran' => 'sometimes|boolean'
        ]);

        try {
            // Hapus lampiran jika diminta
            if ($request->delete_lampiran && $reply->lampiran) {
                Storage::disk('public')->delete($reply->lampiran);
                $validated['lampiran'] = null;
            }

            // Upload lampiran baru jika ada
            if ($request->hasFile('lampiran')) {
                if ($reply->lampiran) {
                    Storage::disk('public')->delete($reply->lampiran);
                }

                $file = $request->file('lampiran');
                $fileName = Str::random(20) . '.' . $file->getClientOriginalExtension();
                $validated['lampiran'] = $file->storeAs('surat_keluar', $fileName, 'public');
            }

            $reply->update($validated);
            $letter = Letter::where('responded', $reply->id)->first();

            if (!$letter) {
                return redirect()->route('outgoing.index')->with([
                    'message' => 'Tidak ditemukan surat yang dibalas oleh surat ini.',
                    'icon' => 'error'
                ]);
            }

            return redirect()->route('reply.index', ['letter' => $letter->id])->with([
                'message' => 'Surat Balasan berhasil diperbarui',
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
        //
    }
}
