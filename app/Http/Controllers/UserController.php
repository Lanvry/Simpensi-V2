<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Bidang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }
        return view('users.index', [
            'users' => User::where('role', '!=', 'admin')->get(),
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
        return view('users.create', [
            'bidangs' => Bidang::all(),
        ]);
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:255',
            'bidang' => 'required|string|max:255',
        ]);

        dd($request->all());


        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt("password123"),
            'bidang' => $request->bidang,
        ]);

        return redirect()->route('users.index')->with([
            'message' => 'User created successfully!',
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
        $user = User::findOrFail($id);
        return view('users.edit', [
            'user' => $user,
            'bidangs' => Bidang::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        if (Auth::user()->role != 'admin') {
            return view('dashboard');
        }
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'bidang' => 'required|string|max:255',
            'is_active' => 'sometimes|boolean',
            'reset_password' => 'sometimes|boolean'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'bidang' => $request->bidang,
            'is_active' => $request->has('is_active') ? 1 : 0
        ];

        // Handle password reset if checkbox is checked
        if ($request->has('reset_password') && $request->reset_password) {
            $data['password'] = bcrypt('password123'); // Default reset password
        }

        $user->update($data);

        return redirect()->route('users.index')->with([
            'message' => 'User updated successfully!',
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
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with([
            'message' => 'User deleted successfully!',
            'icon' => 'success'
        ]);
    }
}
