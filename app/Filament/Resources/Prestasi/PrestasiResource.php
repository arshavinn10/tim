<?php

namespace App\Filament\Resources\Prestasi;

use App\Filament\Resources\Concerns\HasContentTableActions;
use App\Filament\Resources\Prestasi\Pages\ManagePrestasi;
use App\Models\Prestasi;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PrestasiResource extends Resource
{
    use HasContentTableActions;

    protected static ?string $model = Prestasi::class;

    protected static ?string $slug = 'achievements';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTrophy;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getNavigationLabel(): string
    {
        return 'Prestasi';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Konten Website';
    }

    public static function getModelLabel(): string
    {
        return 'prestasi';
    }

    public static function getPluralModelLabel(): string
    {
        return 'prestasi';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Nama prestasi')->required()->maxLength(255),
            Textarea::make('description')->label('Deskripsi')->rows(6)->columnSpanFull(),
            DatePicker::make('achievement_date')->label('Tanggal prestasi'),
            TextInput::make('image')->label('Path gambar')->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            TextColumn::make('title')->label('Prestasi')->searchable()->sortable(),
            TextColumn::make('achievement_date')->label('Tanggal')->date()->sortable(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePrestasi::route('/'),
        ];
    }
}
