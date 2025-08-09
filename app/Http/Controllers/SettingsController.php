<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        if (Auth::user()->role != "admin") {
            return back()->with([
                'message' => 'Mohon Maaf Anda Tidak Diizinkan Memasuki Halaman Settings',
                'icon' => 'error'
            ]);
        }
        $settings = SchoolSetting::first();
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'school_logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'kepala_sekolah' => 'required|string|max:255',
            'nip' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'website' => 'required|url|max:255',
        ]);

        $settings = SchoolSetting::firstOrNew();

        // Handle logo upload
        if ($request->hasFile('school_logo')) {
            // Delete old logo if exists
            if ($settings->school_logo) {
                Storage::delete($settings->school_logo);
            }

            $path = $request->file('school_logo')->store('public/school_logos');
            $validated['school_logo'] = str_replace('public/', '', $path);
        } else {
            unset($validated['school_logo']);
        }

        $settings->fill($validated);
        $settings->save();

        return back()->with([
            'message' => 'Pengaturan berhasil diperbarui',
            'icon' => 'success'
        ]);
    }
    public function schoolsData()
    {
        return response()->json([
            'response' => 200,
            'data' => SchoolSetting::first()
        ]);
    }
}
