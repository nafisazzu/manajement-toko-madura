<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Program extends Model
{
    protected $table = 'programs';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
    ];

    protected static function booted(): void
    {
        // Slug dibuat sekali saat program dibuat dan TIDAK berubah saat nama diedit,
        // supaya URL yang sudah terindeks tidak putus.
        static::creating(function (Program $program): void {
            if (blank($program->slug)) {
                $program->slug = static::uniqueSlug($program->name);
            }
        });
    }

    public static function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'program';
        $slug = $base;
        $i = 2;

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    /**
     * Route model binding memakai slug: /program/{slug}.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Alias agar $program->nama tetap mengembalikan nilai kolom name.
     */
    public function getNamaAttribute(): ?string
    {
        return $this->attributes['name'] ?? null;
    }

    /**
     * URL publik untuk gambar program di disk public.
     */
    public function imageUrl(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    /**
     * Alt text deskriptif untuk gambar program.
     */
    public function imageAlt(): string
    {
        return 'Gambar program ' . $this->name . ' Toko Madura';
    }
}
