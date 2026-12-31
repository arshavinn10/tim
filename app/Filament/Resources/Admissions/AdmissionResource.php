<?php

namespace App\Filament\Resources\Admissions;

use App\Filament\Resources\Admissions\Pages\ManageAdmissions;
use App\Filament\Resources\Concerns\HasContentTableActions;
use App\Models\Admission;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AdmissionResource extends Resource
{
    use HasContentTableActions;

    protected static ?string $model = Admission::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getNavigationLabel(): string
    {
        return 'PPDB / SPMB';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Konten Website';
    }

    public static function getModelLabel(): string
    {
        return 'informasi penerimaan';
    }

    public static function getPluralModelLabel(): string
    {
        return 'informasi PPDB / SPMB';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Judul')->required()->maxLength(255),
            Textarea::make('description')->label('Deskripsi')->rows(4)->columnSpanFull(),
            DatePicker::make('start_date')
                ->label('Tanggal mulai')
                ->rules(['nullable', 'date', 'before_or_equal:end_date']),
            DatePicker::make('end_date')
                ->label('Tanggal akhir')
                ->rules(['nullable', 'date', 'after_or_equal:start_date']),
            Select::make('status')
                ->label('Status')
                ->options(['draft' => 'Draf', 'published' => 'Terbit'])
                ->default('draft')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            TextColumn::make('title')->label('Judul')->searchable()->sortable(),
            TextColumn::make('status')->label('Status')->badge(),
            TextColumn::make('start_date')->label('Mulai')->date()->sortable(),
            TextColumn::make('end_date')->label('Berakhir')->date()->sortable(),
        ], [
            SelectFilter::make('status')
                ->label('Status')
                ->options(['draft' => 'Draf', 'published' => 'Terbit']),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAdmissions::route('/'),
        ];
    }
}
