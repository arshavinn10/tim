<?php

namespace App\Filament\Resources\GalleryItems;

use App\Filament\Resources\Concerns\HasContentTableActions;
use App\Filament\Resources\GalleryItems\Pages\ManageGalleryItems;
use App\Models\GalleryItem;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GalleryItemResource extends Resource
{
    use HasContentTableActions;

    protected static ?string $model = GalleryItem::class;

    protected static ?string $slug = 'galleries';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getNavigationLabel(): string
    {
        return 'Galeri';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Konten Website';
    }

    public static function getModelLabel(): string
    {
        return 'media galeri';
    }

    public static function getPluralModelLabel(): string
    {
        return 'galeri';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Judul')->required()->maxLength(255),
            Textarea::make('description')->label('Keterangan')->rows(4)->columnSpanFull(),
            TextInput::make('image')->label('Path gambar')->required()->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            TextColumn::make('title')->label('Judul')->searchable()->sortable(),
            TextColumn::make('image')->label('Gambar')->limit(50)->toggleable(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageGalleryItems::route('/'),
        ];
    }
}
