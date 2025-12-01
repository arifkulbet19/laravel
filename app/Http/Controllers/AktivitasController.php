<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aktivitas;
use Illuminate\Support\Facades\Validator;

class AktivitasController extends Controller
{
    public function index()
    {
        $aktivitas = Aktivitas::all();
        return view('aktivitas.index', compact('aktivitas'));
    }

    public function create()
    {
        return view('aktivitas.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_aktivitas' => 'required|string|max:255',
            'email' => 'required|email',
            'deskripsi' => 'nullable|string',
            'tanggal' => 'required|date',
        ]);

        if ($validator->fails()) {
            return redirect()->route('aktivitas.create')
                ->withErrors($validator)
                ->withInput();
        }

        Aktivitas::create([
            'nama_aktivitas' => $request->nama_aktivitas,
            'email' => $request->email,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $aktivitas = Aktivitas::findOrFail($id);
        return view('aktivitas.edit', compact('aktivitas'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_aktivitas' => 'required|string|max:255',
            'email' => 'required|email',
            'deskripsi' => 'nullable|string',
            'tanggal' => 'required|date',
        ]);

        if ($validator->fails()) {
            return redirect()->route('aktivitas.edit', $id)
                ->withErrors($validator)
                ->withInput();
        }

        $aktivitas = Aktivitas::findOrFail($id);
        $aktivitas->update([
            'nama_aktivitas' => $request->nama_aktivitas,
            'email' => $request->email,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil diupdate!');
    }

    public function destroy($id)
    {
        $aktivitas = Aktivitas::findOrFail($id);
        $aktivitas->delete();

        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil dihapus!');
    }
}