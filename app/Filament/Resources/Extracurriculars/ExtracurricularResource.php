<?php

namespace App\Filament\Resources\Extracurriculars;

use App\Filament\Resources\Concerns\HasContentTableActions;
use App\Filament\Resources\Extracurriculars\Pages\ManageExtracurriculars;
use App\Models\ExtracurricularEntry;
use BackedEnum;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ExtracurricularResource extends Resource
{
    use HasContentTableActions;

    protected static ?string $model = ExtracurricularEntry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRocketLaunch;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationLabel(): string
    {
        return 'Ekstrakurikuler';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Konten Website';
    }

    public static function getModelLabel(): string
    {
        return 'ekstrakurikuler';
    }

    public static function getPluralModelLabel(): string
    {
        return 'ekstrakurikuler';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Hidden::make('created_by')->default(fn (): ?int => auth()->id()),
            TextInput::make('name')->label('Nama kegiatan')->required()->maxLength(120),
            TextInput::make('slug')->label('Slug URL')->required()->maxLength(180)->unique(ignoreRecord: true),
            Textarea::make('description')->label('Deskripsi')->rows(6)->columnSpanFull(),
            TextInput::make('image_path')->label('Path gambar')->maxLength(255),
            Toggle::make('is_active')->label('Tampilkan di website')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            TextColumn::make('name')->label('Nama kegiatan')->searchable()->sortable(),
            TextColumn::make('slug')->label('Slug')->searchable(),
            ToggleColumn::make('is_active')->label('Aktif'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageExtracurriculars::route('/'),
        ];
    }
}
