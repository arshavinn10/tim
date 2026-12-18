<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->renameIfNeeded('majors', 'kehalian');
        $this->renameIfNeeded('posts', 'berita');
        $this->renameIfNeeded('achievements', 'prestasi');
    }

    public function down(): void
    {
        $this->renameIfNeeded('kehalian', 'majors');
        $this->renameIfNeeded('berita', 'posts');
        $this->renameIfNeeded('prestasi', 'achievements');
    }

    private function renameIfNeeded(string $from, string $to): void
    {
        if (Schema::hasTable($from) && ! Schema::hasTable($to)) {
            Schema::rename($from, $to);
        }
    }
};
