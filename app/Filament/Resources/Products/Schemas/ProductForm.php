<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

/**
 * KITA BUAT GENERIC:
 * - Terima $schemaOrForm yang bisa berupa \Filament\Schemas\Schema ATAU \Filament\Forms\Form
 * - Kembalikan objek yang sama setelah disuntik schema komponennya
 */
class ProductForm
{
    /**
     * @param  mixed  $schemaOrForm  \Filament\Schemas\Schema|\Filament\Forms\Form
     * @return mixed                  Objek builder yang sama (Schema/Form)
     */
    public static function configure($schemaOrForm)
    {
        return $schemaOrForm->schema([
            TextInput::make('product_name')
                ->label('Product Name')
                ->placeholder('Masukkan nama produk')
                ->required()
                ->maxLength(255),

            TextInput::make('product_code')
                ->label('Product Code')
                ->placeholder('Contoh: PRD-001')
                ->required()
                ->maxLength(100),

            TextInput::make('price')
                ->label('Price')
                ->placeholder('Contoh: 15000')
                ->numeric()
                ->required(),

            DatePicker::make('tanggal_masuk')
                ->label('Tanggal Masuk')
                ->required(),

            TextInput::make('quantity')
                ->label('Quantity')
                ->numeric()
                ->step(0.01)
                ->default(0.00)
                ->placeholder('10.00')
                ->required(),

            SpatieMediaLibraryFileUpload::make('product_images')
                ->label('Foto Produk')
                ->collection('product_images') // sesuai registerMediaCollections di model
                ->multiple()                    // bisa upload banyak gambar
                ->reorderable()                 // drag & drop urutan gambar
                ->conversion('thumb')           // pakai versi thumbnail
                ->imagePreviewHeight('200')     // tinggi preview
                ->panelLayout('grid')           // layout rapi dalam grid
                ->columnSpanFull(),             // biar lebar penuh    
        ]);
    }
}
