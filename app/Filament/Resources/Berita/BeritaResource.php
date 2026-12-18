<?php

namespace App\Filament\Resources\Berita;

use App\Filament\Resources\Berita\Pages\ManageBerita;
use App\Filament\Resources\Concerns\HasContentTableActions;
use App\Models\Berita;
use BackedEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class BeritaResource extends Resource
{
    use HasContentTableActions;

    protected static ?string $model = Berita::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getNavigationLabel(): string
    {
        return 'Berita';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Konten Website';
    }

    public static function getModelLabel(): string
    {
        return 'konten';
    }

    public static function getPluralModelLabel(): string
    {
        return 'berita';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Hidden::make('created_by')->default(fn () => Auth::id()),
            Select::make('type')
                ->label('Jenis konten')
                ->options(['berita' => 'Berita', 'pengumuman' => 'Pengumuman'])
                ->required(),
            TextInput::make('title')->label('Judul')->required()->maxLength(200),
            TextInput::make('slug')->label('Slug URL')->required()->maxLength(180)->unique(ignoreRecord: true),
            Textarea::make('excerpt')->label('Ringkasan')->rows(3)->columnSpanFull(),
            RichEditor::make('body')->label('Isi konten')->required()->columnSpanFull(),
            TextInput::make('image_path')->label('Path gambar utama')->maxLength(255),
            Select::make('status')
                ->label('Status')
                ->options(['draft' => 'Draf', 'published' => 'Terbit'])
                ->default('draft')
                ->required(),
            DateTimePicker::make('published_at')->label('Waktu terbit'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            TextColumn::make('title')->label('Judul')->searchable()->sortable(),
            TextColumn::make('type')->label('Jenis')->badge(),
            TextColumn::make('status')->label('Status')->badge(),
            TextColumn::make('createdBy.name')->label('Penulis')->toggleable(),
            TextColumn::make('published_at')->label('Waktu terbit')->dateTime('d M Y, H:i')->sortable(),
        ], [
            SelectFilter::make('type')
                ->label('Jenis konten')
                ->options(['berita' => 'Berita', 'pengumuman' => 'Pengumuman']),
            SelectFilter::make('status')
                ->label('Status')
                ->options(['draft' => 'Draf', 'published' => 'Terbit']),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageBerita::route('/'),
        ];
    }
}
