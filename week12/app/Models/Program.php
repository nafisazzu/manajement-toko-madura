<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $table = 'programs';

    protected $fillable = [
        'name',
        'description',
        'image',
    ];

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
}
