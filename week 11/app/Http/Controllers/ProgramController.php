<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    /**
     * GET /api/programs
     * Menampilkan semua program.
     */
    public function index(): JsonResponse
    {
        $programs = Program::query()->latest()->get();

        return response()->json([
            'data' => $programs,
        ], 200);
    }

    /**
     * POST /api/programs
     * Membuat program baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $program = Program::query()->create($validated);

        return response()->json([
            'data'    => $program,
            'message' => 'Program berhasil dibuat.',
        ], 201);
    }

    /**
     * PUT /api/programs/{id}
     * Mengupdate program berdasarkan ID.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $program = Program::query()->find($id);

        if (! $program) {
            return response()->json([
                'message' => 'Program tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $program->update($validated);

        return response()->json([
            'data'    => $program,
            'message' => 'Program berhasil diupdate.',
        ], 200);
    }

    /**
     * DELETE /api/programs/{id}
     * Menghapus program berdasarkan ID.
     */
    public function destroy(int $id): JsonResponse
    {
        $program = Program::query()->find($id);

        if (! $program) {
            return response()->json([
                'message' => 'Program tidak ditemukan.',
            ], 404);
        }

        $program->delete();

        return response()->json([
            'message' => 'Program berhasil dihapus.',
        ], 200);
    }
}
