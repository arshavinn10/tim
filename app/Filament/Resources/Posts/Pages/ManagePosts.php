<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Pages\ManageContentRecords;
use App\Filament\Resources\Posts\PostResource;

class ManagePosts extends ManageContentRecords
{
    protected static string $resource = PostResource::class;
}
