<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'product_name',
        'product_code',
        'price',
        'tanggal_masuk',
        'quantity',
    ];

    /**
     * Definisikan koleksi media yang tersedia.
     */
    public function registerMediaCollections(): void
    {
        // Koleksi utama untuk foto produk
        $this->addMediaCollection('product_images')
            ->useDisk('public') // pastikan kamu sudah buat storage:link
            ->singleFile();     // ubah ke multiple() kalau ingin lebih dari 1 gambar
    }

    /**
     * Konversi gambar otomatis (opsional).
     */
    public function registerMediaConversions(\Spatie\MediaLibrary\MediaCollections\Models\Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(300)
            ->height(300)
            ->sharpen(10)
            ->nonQueued(); // biar langsung diproses tanpa queue
    }
}
