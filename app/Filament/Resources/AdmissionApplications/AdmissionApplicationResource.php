<?php

namespace App\Filament\Resources\AdmissionApplications;

use App\Filament\Resources\AdmissionApplications\Pages\ManageAdmissionApplications;
use App\Filament\Resources\Concerns\HasContentTableActions;
use App\Models\AdmissionApplication;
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

class AdmissionApplicationResource extends Resource
{
    use HasContentTableActions;

    protected static ?string $model = AdmissionApplication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $recordTitleAttribute = 'applicant_name';

    public static function getNavigationLabel(): string
    {
        return 'Pendaftar PMB';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Penerimaan';
    }

    public static function getModelLabel(): string
    {
        return 'pendaftar';
    }

    public static function getPluralModelLabel(): string
    {
        return 'pendaftar PMB';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('admission_id')
                ->label('Periode PMB')
                ->relationship('admission', 'title')
                ->required(),
            Select::make('major_id')
                ->label('Program keahlian')
                ->relationship('major', 'name')
                ->required(),
            TextInput::make('applicant_name')->label('Nama lengkap')->required()->maxLength(255),
            TextInput::make('nisn')->label('NISN')->required()->maxLength(20),
            TextInput::make('birth_place')->label('Tempat lahir')->required()->maxLength(100),
            DatePicker::make('birth_date')->label('Tanggal lahir')->required(),
            Select::make('gender')
                ->label('Jenis kelamin')
                ->options(['Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan'])
                ->required(),
            TextInput::make('email')->label('Email')->email()->required()->maxLength(255),
            TextInput::make('phone')->label('Nomor telepon')->required()->maxLength(20),
            Textarea::make('address')->label('Alamat')->required()->columnSpanFull(),
            TextInput::make('origin_school')->label('Sekolah asal')->required()->maxLength(255),
            Select::make('status')
                ->label('Status')
                ->options([
                    'pending' => 'Menunggu',
                    'verified' => 'Terverifikasi',
                    'accepted' => 'Diterima',
                    'rejected' => 'Ditolak',
                ])
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            TextColumn::make('applicant_name')->label('Nama')->searchable()->sortable(),
            TextColumn::make('nisn')->label('NISN')->searchable(),
            TextColumn::make('admission.title')->label('Periode')->searchable(),
            TextColumn::make('major.name')->label('Jurusan')->searchable(),
            TextColumn::make('status')->label('Status')->badge(),
            TextColumn::make('created_at')->label('Tanggal daftar')->dateTime('d M Y')->sortable(),
        ], [
            SelectFilter::make('status')
                ->label('Status')
                ->options([
                    'pending' => 'Menunggu',
                    'verified' => 'Terverifikasi',
                    'accepted' => 'Diterima',
                    'rejected' => 'Ditolak',
                ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAdmissionApplications::route('/'),
        ];
    }
}
