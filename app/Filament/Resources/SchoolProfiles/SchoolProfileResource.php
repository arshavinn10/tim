<?php

namespace App\Filament\Resources\SchoolProfiles;

use App\Filament\Resources\SchoolProfiles\Pages\ManageSchoolProfiles;
use App\Models\SchoolProfile;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SchoolProfileResource extends Resource
{
    protected static ?string $model = SchoolProfile::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static ?string $recordTitleAttribute = 'school_name';

    public static function getNavigationLabel(): string
    {
        return 'Profil Sekolah';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Konten Website';
    }

    public static function getModelLabel(): string
    {
        return 'profil sekolah';
    }

    public static function getPluralModelLabel(): string
    {
        return 'profil sekolah';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('school_name')->label('Nama sekolah')->required()->maxLength(255),
            TextInput::make('principal_name')->label('Nama kepala sekolah')->maxLength(255),
            TextInput::make('principal_photo')->label('Path foto kepala sekolah')->maxLength(255),
            Textarea::make('description')->label('Deskripsi')->rows(5)->columnSpanFull(),
            Textarea::make('vision')->label('Visi')->rows(3),
            Textarea::make('mission')->label('Misi')->rows(5),
            Textarea::make('address')->label('Alamat')->rows(3)->columnSpanFull(),
            TextInput::make('phone')->label('Telepon')->tel()->maxLength(20),
            TextInput::make('email')->label('Email')->email()->maxLength(255),
            TextInput::make('logo')->label('Path logo')->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('school_name')->label('Nama sekolah')->searchable()->sortable(),
                TextColumn::make('principal_name')->label('Kepala sekolah')->searchable(),
                TextColumn::make('email')->label('Email'),
                TextColumn::make('updated_at')->label('Diperbarui')->dateTime('d M Y, H:i')->sortable(),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->defaultSort('updated_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSchoolProfiles::route('/'),
        ];
    }
}
