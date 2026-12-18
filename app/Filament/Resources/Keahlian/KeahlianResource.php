<?php

namespace App\Filament\Resources\Keahlian;

use App\Filament\Resources\Concerns\HasContentTableActions;
use App\Filament\Resources\Keahlian\Pages\ManageKeahlian;
use App\Models\Keahlian;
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

class KeahlianResource extends Resource
{
    use HasContentTableActions;

    protected static ?string $model = Keahlian::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationLabel(): string
    {
        return 'Program Keahlian';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Konten Website';
    }

    public static function getModelLabel(): string
    {
        return 'program keahlian';
    }

    public static function getPluralModelLabel(): string
    {
        return 'program keahlian';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Hidden::make('created_by')->default(fn (): ?int => auth()->id()),
            TextInput::make('name')->label('Nama program')->required()->maxLength(120),
            TextInput::make('slug')->label('Slug URL')->required()->maxLength(180)->unique(ignoreRecord: true),
            Textarea::make('description')->label('Deskripsi')->rows(6)->columnSpanFull(),
            TextInput::make('image_path')->label('Path gambar')->maxLength(255),
            Toggle::make('is_active')->label('Tampilkan di website')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            TextColumn::make('name')->label('Nama program')->searchable()->sortable(),
            TextColumn::make('slug')->label('Slug')->searchable(),
            TextColumn::make('createdBy.name')->label('Dibuat oleh')->toggleable(),
            ToggleColumn::make('is_active')->label('Aktif'),
            TextColumn::make('updated_at')->label('Diperbarui')->dateTime('d M Y')->sortable(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageKeahlian::route('/'),
        ];
    }
}
