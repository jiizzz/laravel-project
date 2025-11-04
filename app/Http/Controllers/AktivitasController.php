<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aktivitas;

class AktivitasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->is_admin) {
                abort(403, 'Akses hanya untuk admin');
            }
            return $next($request);
        })->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index()
    {
        $aktivitas = Aktivitas::orderBy('tanggal', 'desc')->get();
        return view('aktivitas.index', compact('aktivitas'));
    }

    public function create()
    {
        return view('aktivitas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'deskripsi'      => 'nullable|string',
            'tanggal'        => 'required|date',
            'status'         => 'required|string'
        ]);
        Aktivitas::create($request->all());
        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $aktivitas = Aktivitas::findOrFail($id);
        return view('aktivitas.edit', compact('aktivitas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'deskripsi'      => 'nullable|string',
            'tanggal'        => 'required|date',
            'status'         => 'required|string'
        ]);
        $aktivitas = Aktivitas::findOrFail($id);
        $aktivitas->update($request->all());
        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil diupdate!');
    }

    public function destroy($id)
    {
        $aktivitas = Aktivitas::findOrFail($id);
        $aktivitas->delete();
        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil dihapus!');
    }
}