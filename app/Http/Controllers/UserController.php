<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::paginate(10);

        return view('admin.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:staff,admin',
            'password' => 'required|min:8',
        ]);

        $user = User::create([
            'name' => $validate['name'],
            'email' => $validate['email'],
            'password' => Hash::make($validate['password'])
        ]);

        $user->role = $validate['role'];
        $user->save();

        return redirect()->route('admin.index')->with('success', 'User berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);

        $transactions = $user->stockTransactions()->with('product')->latest()->get();

        return view('admin.show', compact('user', 'transactions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);

        return view('admin.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validate = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email,'. $user->id,
            'role' => 'required|in:staff,admin',
            'password' => 'nullable|min:8'
        ]);

        if(!empty($validate['password'])) {
            $validate['password'] = Hash::make($validate['password']);
        } else {
            unset($validate['password']);
        }

        if($user->id === auth()->id() && $validate['role'] !== 'admin') {
            return back()->withInput()->with('error', 'Kamu tidak bisa menurunkan rolemu sendiri');
        }

        $user->update($validate);

        $user->role = $validate['role'];
        $user->save();

        return redirect()->route('admin.index')->with('success', 'User berhasil diupdate');
    }

    public function toggleActive(string $id)
    {
        $user = User::findOrFail($id);

        if($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menonaktifkan akun sendiri');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        return back()->with('success', 'Status user berhasil diubah');
    }

}
