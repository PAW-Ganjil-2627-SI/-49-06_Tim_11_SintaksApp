<?php

namespace App\Http\Controllers;
use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::orderBy('id', 'desc')->get();
        return view('dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nidn' => 'required',
            'jabatan' => 'required',
            'kepakaran' => 'required',
        ]);

        Dosen::create($request->all());

        return redirect()->route('dosen.index');
    }

    public function edit($id)
    {
        $dosen = Dosen::findOrFail($id);
        return view('dosen.edit', compact('dosen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nidn' => 'required',
            'jabatan' => 'required',
            'kepakaran' => 'required',
        ]);

        $dosen = Dosen::findOrFail($id);
        $dosen->update($request->all());

        return redirect()->route('dosen.index');
    }

    public function destroy($id)
    {
    // Validasi hak akses: Hanya admin yang boleh menghapus
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action. Anda tidak memiliki hak akses untuk menghapus data.');
        }

        $dosen = Dosen::findOrFail($id);
        $dosen->delete();

        return redirect()->route('dosen.index');

    }
}
