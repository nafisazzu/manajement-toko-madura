<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProgramController extends Controller
{
    /**
     * Task 04 — Menampilkan semua program beserta gambarnya dari storage.
     */
    public function index(): View
    {
        $programs = Program::query()->latest('id')->get();

        return view('programs.index', [
            'programs' => $programs,
        ]);
    }

    /**
     * Task 02 — Menampilkan form tambah program dengan upload gambar.
     */
    public function create(): View
    {
        return view('programs.create', [
            'program' => new Program(),
        ]);
    }

    /**
     * Task 02 & 03 — Validasi file gambar, simpan ke storage/app/public/programs, lalu simpan path ke DB.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            self::validationRules(requireImage: true),
            self::validationMessages(),
        );

        $file = $request->file('image');
        $path = $file->store('programs', 'public');

        $program = Program::query()->create([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'image'       => $path,
        ]);

        return redirect()
            ->route('programs.index')
            ->with('sukses', "Program \"{$program->name}\" beserta gambar berhasil ditambahkan.");
    }

    /**
     * Task 04 — Menampilkan detail satu program beserta gambar publiknya.
     */
    public function show(Program $program): View
    {
        return view('programs.show', [
            'program' => $program,
        ]);
    }

    /**
     * Menampilkan form edit program.
     */
    public function edit(Program $program): View
    {
        return view('programs.edit', [
            'program' => $program,
        ]);
    }

    /**
     * Memperbarui data program dan mengganti gambar jika file baru diunggah.
     */
    public function update(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate(
            self::validationRules(requireImage: false),
            self::validationMessages(),
        );

        $data = [
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
        ];

        if ($request->hasFile('image')) {
            if ($program->image) {
                Storage::disk('public')->delete($program->image);
            }

            $file = $request->file('image');
            $data['image'] = $file->store('programs', 'public');
        }

        $program->update($data);

        return redirect()
            ->route('programs.show', $program)
            ->with('sukses', "Program \"{$program->name}\" berhasil diperbarui.");
    }

    /**
     * Menghapus program beserta file gambarnya dari storage.
     */
    public function destroy(Program $program): RedirectResponse
    {
        $name = $program->name;

        if ($program->image) {
            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        return redirect()
            ->route('programs.index')
            ->with('sukses', "Program \"{$name}\" berhasil dihapus.");
    }

    /**
     * Aturan validasi bersama untuk store/update (dipakai juga oleh API controller).
     *
     * @return array<string, mixed>
     */
    public static function validationRules(bool $requireImage = true): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image'       => $requireImage ? 'required|image|max:2048' : 'nullable|image|max:2048',
        ];
    }

    /**
     * Pesan validasi yang mudah dipahami pengguna.
     *
     * @return array<string, string>
     */
    public static function validationMessages(): array
    {
        return [
            'name.required'  => 'Nama program wajib diisi.',
            'name.max'       => 'Nama program maksimal 255 karakter.',
            'image.required' => 'Gambar program wajib diunggah.',
            'image.image'    => 'File yang diunggah harus berupa gambar (JPG, JPEG, PNG, GIF, BMP, SVG, atau WEBP).',
            'image.max'      => 'Ukuran gambar terlalu besar. Maksimal 2048 KB (2 MB).',
        ];
    }
}
