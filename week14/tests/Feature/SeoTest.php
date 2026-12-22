<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    private function program(string $name = 'Program Sembako Murah'): Program
    {
        return Program::create([
            'name'        => $name,
            'description' => 'Diskon sembako setiap hari Senin untuk pelanggan Toko Madura.',
        ]);
    }

    public function test_slug_is_generated_unique_and_stable_on_rename(): void
    {
        $a = $this->program();
        $b = $this->program();

        $this->assertSame('program-sembako-murah', $a->slug);
        $this->assertSame('program-sembako-murah-2', $b->slug);

        $a->update(['name' => 'Nama Baru']);
        $this->assertSame('program-sembako-murah', $a->fresh()->slug);
    }

    public function test_detail_page_has_unique_title_description_canonical_and_single_h1(): void
    {
        $program = $this->program();

        $response = $this->get(route('programs.show', $program));

        $response->assertOk();
        $response->assertSee('<title>Program Sembako Murah | Toko Madura</title>', false);
        $response->assertSee('<meta name="description" content="Diskon sembako setiap hari Senin', false);
        $response->assertSee('<link rel="canonical" href="' . url('/program/program-sembako-murah') . '">', false);
        $response->assertSee('<main id="konten"', false);
        $this->assertSame(1, substr_count($response->getContent(), '<h1'));
    }

    public function test_admin_form_pages_are_noindex(): void
    {
        $program = $this->program();

        $this->get(route('programs.create'))->assertSee('content="noindex, nofollow"', false);
        $this->get(route('programs.edit', $program))->assertSee('content="noindex, nofollow"', false);
    }

    public function test_sitemap_lists_program_urls_and_robots_points_to_sitemap(): void
    {
        $program = $this->program();

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk();
        $sitemap->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $sitemap->assertSee('<loc>' . url('/program') . '</loc>', false);
        $sitemap->assertSee('<loc>' . route('programs.show', $program) . '</loc>', false);

        $robots = $this->get('/robots.txt');
        $robots->assertOk();
        $robots->assertSee('Sitemap: ' . url('/sitemap.xml'));
        $robots->assertSee('Disallow: /api/');
    }

    public function test_old_urls_redirect_permanently_to_new_urls(): void
    {
        $program = $this->program();

        $this->get('/')->assertStatus(301)->assertRedirect('/program');
        $this->get('/programs')->assertStatus(301)->assertRedirect('/program');
        $this->get('/programs/' . $program->id)
            ->assertStatus(301)
            ->assertRedirect(route('programs.show', $program));
    }
}
