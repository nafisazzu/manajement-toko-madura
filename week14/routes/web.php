<?php

use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SeoController;
use App\Models\Program;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Week 14: SEO & Frontend Optimization
|--------------------------------------------------------------------------
| URL deskriptif: /program, /program/{slug}, /program/tambah, /program/{slug}/ubah
*/

// Technical SEO
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');

// Redirect 301: URL lama (Week 12-13) -> URL baru, supaya link lama tidak putus.
Route::permanentRedirect('/', '/program');
Route::permanentRedirect('/programs', '/program');
Route::get('/programs/{id}', function (int $id) {
    $program = Program::query()->find($id);

    return $program
        ? redirect()->route('programs.show', $program, 301)
        : redirect('/program', 301);
})->whereNumber('id');

// Ganti segmen bawaan Laravel (create/edit) dengan kata bahasa Indonesia.
Route::resourceVerbs([
    'create' => 'tambah',
    'edit'   => 'ubah',
]);

Route::resource('program', ProgramController::class)->names('programs');
