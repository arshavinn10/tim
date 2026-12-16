<?php

namespace App\Filament\Resources\GalleryItems;

use App\Filament\Resources\Concerns\HasContentTableActions;
use App\Filament\Resources\GalleryItems\Pages\ManageGalleryItems;
use App\Models\GalleryItem;
use BackedEnum;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class GalleryItemResource extends Resource
{
    use HasContentTableActions;

    protected static ?string $model = GalleryItem::class;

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
            Hidden::make('created_by')->default(fn (): ?int => auth()->id()),
            Select::make('media_type')
                ->label('Jenis media')
                ->options(['foto' => 'Foto', 'video' => 'Video'])
                ->required(),
            TextInput::make('title')->label('Judul')->required()->maxLength(200),
            Textarea::make('caption')->label('Keterangan')->rows(4)->columnSpanFull(),
            TextInput::make('media_source')
                ->label('Path file atau URL video')
                ->helperText('Isi dengan path file pada storage atau URL video.')
                ->required()
                ->maxLength(255),
            Toggle::make('is_published')->label('Tampilkan di website')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            TextColumn::make('title')->label('Judul')->searchable()->sortable(),
            TextColumn::make('media_type')->label('Jenis')->badge(),
            TextColumn::make('media_source')->label('Sumber')->limit(50)->toggleable(),
            ToggleColumn::make('is_published')->label('Ditampilkan'),
        ], [
            SelectFilter::make('media_type')
                ->label('Jenis media')
                ->options(['foto' => 'Foto', 'video' => 'Video']),
            TernaryFilter::make('is_published')
                ->label('Status publikasi')
                ->trueLabel('Ditampilkan')
                ->falseLabel('Disembunyikan'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageGalleryItems::route('/'),
        ];
    }
}
