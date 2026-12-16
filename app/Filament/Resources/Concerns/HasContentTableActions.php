<?php

namespace App\Filament\Resources\Concerns;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

trait HasContentTableActions
{
    protected static function contentTable(Table $table, array $columns, array $filters = []): Table
    {
        return $table
            ->columns($columns)
            ->filters($filters)
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus yang dipilih'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
