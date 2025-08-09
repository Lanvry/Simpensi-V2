<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('profile');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'telepon' => 'nullable|string|max:20',
        ]);

        try {
            $user->update($validated);

            return back()->with([
                'message' => 'Profil berhasil diperbarui',
                'icon' => 'success'
            ]);
        } catch (\Exception $e) {
            return back()->with([
                'message' => 'Gagal memperbarui profil: ' . $e->getMessage(),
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

    public function updatePassword(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'current_password' => ['required'],
            'new_password' => [
                'required',
                'string',
                Password::min(8)->mixedCase()->numbers()->symbols(),
                'confirmed',
            ],
        ]);

        // ✅ Validasi struktur password
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->with([
                    'message' => 'Password gagal diubah',
                    'icon' => 'error'
                ]);
        }

        // ✅ Validasi manual password lama
        if (!Hash::check($request->current_password, $user->password)) {
            return back()
                ->withErrors(['current_password' => 'Password lama tidak sesuai.'])
                ->with([
                    'message' => 'Password gagal diubah',
                    'icon' => 'error'
                ]);
        }

        // ✅ Simpan password baru
        try {
            $user->update([
                'password' => Hash::make($request->new_password)
            ]);

            return back()->with([
                'message' => 'Password berhasil diubah',
                'icon' => 'success'
            ]);
        } catch (\Exception $e) {
            return back()->with([
                'message' => 'Gagal mengubah password: ' . $e->getMessage(),
                'icon' => 'error'
            ]);
        }
    }
}
