<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Products\Pages\ViewProduct;
use App\Filament\Resources\Products\Schemas\ProductForm;
use App\Filament\Resources\Products\Tables\ProductsTable;
use App\Models\Product;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Schemas\Schema;            // ⬅️ PENTING: pakai Schema untuk signature method form()
use BackedEnum;                         // ⬅️ untuk tipe navigationIcon

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $recordTitleAttribute = 'product_name';

    /**
     * Signature barunya mengikuti parent:
     * Resource::form(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
     */
    public static function form(Schema $schema): Schema
    {
        return ProductForm::configure($schema);
    }

    /**
     * TETAPKAN seperti biasa (jika nanti error serupa untuk table,
     * kita bisa ubah signature-nya mengikuti versi Resource parent).
     */
    public static function table(Table $table): Table
    {
        return ProductsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'view'   => ViewProduct::route('/{record}'),
            'edit'   => EditProduct::route('/{record}/edit'),
        ];
    }
}
