<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    
    public function index()
    {
        $users = User::all();
        return view('user.index', compact('users'));
    }

    
    public function create()
    {
        return view('user.create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'name' => 'required',
            'password' => 'required|min:4',
            'role' => 'required|in:admin,petugas'
        ]);

        User::create([
            'email' => $request->email,
            'name' => $request->name,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        return redirect()->route('user.index')
                         ->with('success', 'User berhasil ditambahkan');
    }

   
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }

    
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'email' => 'required|email|unique:users,email,' . $id,
            'name' => 'required',
            'role' => 'required|in:admin,petugas'
        ]);

        $data = [
            'email' => $request->email,
            'name' => $request->name,
            'role' => $request->role
        ];

        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('user.index')
                         ->with('success', 'User berhasil diupdate');
    }

    
    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return redirect()->route('user.index')
                         ->with('success', 'User berhasil dihapus');
    }
}