<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pembelian;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function __construct()
    {
        
    }

    public function dashboard(Request $request)
    {
        $today     = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        $totalPenjualanHariIni  = Pembelian::whereDate('tanggal_pembelian', $today)->sum('total_harga');
        $totalPenjualanBulanIni = Pembelian::where('tanggal_pembelian', '>=', $thisMonth)->sum('total_harga');
        $totalTransaksi         = Pembelian::count();
        $totalTransaksiHariIni  = Pembelian::whereDate('tanggal_pembelian', $today)->count();

        $totalUser    = User::count();
        $totalAdmin   = User::where('role', 'admin')->count();
        $totalPetugas = User::where('role', 'petugas')->count();

        $perPage = in_array((int) $request->get('perPage', 10), [10, 30, 50, 100]) ? (int) $request->get('perPage', 10) : 10;

        $transaksiTerbaru = Pembelian::with('details.produk')
            ->latest()
            ->paginate($perPage)
            ->appends(['perPage' => $perPage]);

        $view = auth()->user()->role === 'admin' ? 'admin.dashboard' : 'petugas.dashboard';

        return view($view, compact(
            'totalPenjualanHariIni',
            'totalPenjualanBulanIni',
            'totalTransaksi',
            'totalTransaksiHariIni',
            'totalUser',
            'totalAdmin',
            'totalPetugas',
            'transaksiTerbaru',
            'perPage'
        ));
    }

    public function index()
    {
        $users = User::latest()->get();
        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,petugas',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil dibuat');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,petugas',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil diupdate');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id == auth()->user()->id) {
            return back()->with('error', 'Tidak bisa hapus akun sendiri');
        }

        $user->delete();

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil dihapus');
    }
}