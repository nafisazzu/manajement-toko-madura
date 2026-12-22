<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ProgramController as WebProgramController;
use App\Models\Program;
use App\Support\ImageOptimizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgramController extends Controller
{
    /**
     * GET /api/programs
     */
    public function index(): JsonResponse
    {
        $programs = Program::query()->latest('id')->get()->map(fn (Program $p) => $this->format($p));

        return response()->json([
            'data' => $programs,
        ], 200);
    }

    /**
     * POST /api/programs (multipart/form-data)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate(
            WebProgramController::validationRules(requireImage: true),
            WebProgramController::validationMessages(),
        );

        $path = ImageOptimizer::store($request->file('image'));

        $program = Program::query()->create([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'image'       => $path,
        ]);

        return response()->json([
            'data'    => $this->format($program),
            'message' => 'Program berhasil dibuat.',
        ], 201);
    }

    /**
     * PUT / POST /api/programs/{id}
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $program = Program::query()->find($id);

        if (! $program) {
            return response()->json([
                'message' => 'Program tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate(
            WebProgramController::validationRules(requireImage: false),
            WebProgramController::validationMessages(),
        );

        $data = [
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
        ];

        if ($request->hasFile('image')) {
            if ($program->image) {
                Storage::disk('public')->delete($program->image);
            }

            $data['image'] = ImageOptimizer::store($request->file('image'));
        }

        $program->update($data);

        return response()->json([
            'data'    => $this->format($program),
            'message' => 'Program berhasil diupdate.',
        ], 200);
    }

    /**
     * DELETE /api/programs/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $program = Program::query()->find($id);

        if (! $program) {
            return response()->json([
                'message' => 'Program tidak ditemukan.',
            ], 404);
        }

        if ($program->image) {
            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        return response()->json([
            'message' => 'Program berhasil dihapus.',
        ], 200);
    }

    /**
     * @return array<string, mixed>
     */
    private function format(Program $program): array
    {
        return [
            'id'          => $program->id,
            'name'        => $program->name,
            'slug'        => $program->slug,
            'description' => $program->description,
            'image'       => $program->image,
            'image_url'   => $program->imageUrl(),
            'created_at'  => $program->created_at?->toDateTimeString(),
            'updated_at'  => $program->updated_at?->toDateTimeString(),
        ];
    }
}
