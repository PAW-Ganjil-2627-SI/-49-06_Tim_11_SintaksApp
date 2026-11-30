<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TopikPenelitian;
use Illuminate\Http\Request;

class TopikController extends Controller
{
    // 1. GET - Menampilkan semua data
    public function index()
    {
        return response()->json([
            'status' => true,
            'message' => 'Daftar data topik penelitian',
            'data' => TopikPenelitian::all()
        ], 200);
    }

    // 2. GET by ID - Menampilkan detail satu data
    public function show($id)
    {
        $topik = TopikPenelitian::find($id);

        if (!$topik) {
            return response()->json([
                'status' => false,
                'message' => 'Data topik tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail data topik penelitian',
            'data' => $topik
        ], 200);
    }

    // 3. POST - Menambah data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'topik' => 'required|string|max:255',
            'rumpun_ilmu' => 'required|string|max:255',
            'kata_kunci' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $topik = TopikPenelitian::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data topik berhasil ditambahkan',
            'data' => $topik
        ], 201);
    }

    // 4. PUT - Mengubah data
    public function update(Request $request, $id)
    {
        $topik = TopikPenelitian::find($id);

        if (!$topik) {
            return response()->json([
                'status' => false,
                'message' => 'Data topik tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'topik' => 'required|string|max:255',
            'rumpun_ilmu' => 'required|string|max:255',
            'kata_kunci' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $topik->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data topik berhasil diperbarui',
            'data' => $topik
        ], 200);
    }

    // 5. DELETE - Menghapus data
    public function destroy($id)
    {
        $topik = TopikPenelitian::find($id);

        if (!$topik) {
            return response()->json([
                'status' => false,
                'message' => 'Data topik tidak ditemukan'
            ], 404);
        }

        $topik->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data topik berhasil dihapus'
        ], 200);
    }
}