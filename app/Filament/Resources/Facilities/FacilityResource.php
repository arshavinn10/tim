<?php

namespace App\Filament\Resources\Facilities;

use App\Filament\Resources\Concerns\HasContentTableActions;
use App\Filament\Resources\Facilities\Pages\ManageFacilities;
use App\Models\Facility;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FacilityResource extends Resource
{
    use HasContentTableActions;

    protected static ?string $model = Facility::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationLabel(): string
    {
        return 'Fasilitas';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Konten Website';
    }

    public static function getModelLabel(): string
    {
        return 'fasilitas';
    }

    public static function getPluralModelLabel(): string
    {
        return 'fasilitas';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama fasilitas')->required()->maxLength(255),
            Textarea::make('description')->label('Deskripsi')->rows(6)->columnSpanFull(),
            TextInput::make('image')->label('Path gambar')->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            TextColumn::make('name')->label('Nama fasilitas')->searchable()->sortable(),
            TextColumn::make('updated_at')->label('Diperbarui')->dateTime('d M Y')->sortable(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageFacilities::route('/'),
        ];
    }
}
