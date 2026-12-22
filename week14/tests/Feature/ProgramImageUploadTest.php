<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_programs_table_has_image_column_and_model_can_save_it(): void
    {
        $this->assertTrue(Schema::hasColumn('programs', 'image'));

        $program = Program::create([
            'name'        => 'Program Promo Lebaran',
            'description' => 'Diskon khusus sembako.',
            'image'       => 'programs/promo.png',
        ]);

        $this->assertDatabaseHas('programs', [
            'id'    => $program->id,
            'image' => 'programs/promo.png',
        ]);
        $this->assertSame('Program Promo Lebaran', $program->nama);
    }

    public function test_create_form_uses_multipart_form_data_and_image_input(): void
    {
        $response = $this->get(route('programs.create'));

        $response->assertStatus(200);
        $response->assertSee('enctype="multipart/form-data"', false);
        $response->assertSee('name="image"', false);
    }

    private function fakePng(string $name = 'sample.png', int $kilobytes = 10): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $padding = str_repeat("\0", max(0, ($kilobytes * 1024) - strlen($png)));

        return UploadedFile::fake()->createWithContent($name, $png . $padding);
    }

    public function test_can_upload_valid_image_and_display_it_on_program_pages(): void
    {
        Storage::fake('public');

        $file = $this->fakePng('sembako.png', 10);

        $response = $this->post(route('programs.store'), [
            'name'        => 'Program Sembako Murah',
            'description' => 'Harga hemat setiap hari Senin.',
            'image'       => $file,
        ]);

        $response->assertRedirect(route('programs.index'));

        $program = Program::firstOrFail();
        $this->assertNotNull($program->image);
        $this->assertStringStartsWith('programs/', $program->image);
        Storage::disk('public')->assertExists($program->image);

        $expectedSrc = asset('storage/' . $program->image);

        $indexResponse = $this->get(route('programs.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee($expectedSrc, false);
        $indexResponse->assertSee('alt="Gambar program Program Sembako Murah Toko Madura"', false);

        $showResponse = $this->get(route('programs.show', $program));
        $showResponse->assertStatus(200);
        $showResponse->assertSee($expectedSrc, false);
        $showResponse->assertSee('alt="Gambar program Program Sembako Murah Toko Madura"', false);
    }

    public function test_rejects_request_without_image_file(): void
    {
        $response = $this->from(route('programs.create'))
            ->post(route('programs.store'), [
                'name'        => 'Program Tanpa Gambar',
                'description' => 'Harusnya ditolak.',
            ]);

        $response->assertRedirect(route('programs.create'));
        $response->assertSessionHasErrors('image');
        $this->assertDatabaseCount('programs', 0);
    }

    public function test_rejects_non_image_file(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');

        $response = $this->from(route('programs.create'))
            ->post(route('programs.store'), [
                'name'  => 'Program File PDF',
                'image' => $file,
            ]);

        $response->assertRedirect(route('programs.create'));
        $response->assertSessionHasErrors('image');
        $this->assertDatabaseCount('programs', 0);
    }

    public function test_rejects_image_larger_than_2048_kb(): void
    {
        Storage::fake('public');

        $file = $this->fakePng('oversized.png', 2049);

        $response = $this->from(route('programs.create'))
            ->post(route('programs.store'), [
                'name'  => 'Program Gambar Kebesaran',
                'image' => $file,
            ]);

        $response->assertRedirect(route('programs.create'));
        $response->assertSessionHasErrors('image');
        $this->assertDatabaseCount('programs', 0);
    }

    public function test_update_and_delete_replace_and_clean_up_stored_image(): void
    {
        Storage::fake('public');

        $oldFile = $this->fakePng('lama.png', 10);
        $this->post(route('programs.store'), [
            'name'  => 'Program Awal',
            'image' => $oldFile,
        ]);

        $program = Program::firstOrFail();
        $oldPath = $program->image;
        Storage::disk('public')->assertExists($oldPath);

        $newFile = $this->fakePng('baru.png', 10);
        $updateResponse = $this->put(route('programs.update', $program), [
            'name'        => 'Program Diperbarui',
            'description' => 'Deskripsi baru',
            'image'       => $newFile,
        ]);

        $updateResponse->assertRedirect(route('programs.show', $program));
        $program->refresh();
        $this->assertNotSame($oldPath, $program->image);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($program->image);

        $newPath = $program->image;
        $deleteResponse = $this->delete(route('programs.destroy', $program));
        $deleteResponse->assertRedirect(route('programs.index'));
        Storage::disk('public')->assertMissing($newPath);
        $this->assertDatabaseCount('programs', 0);
    }
}
