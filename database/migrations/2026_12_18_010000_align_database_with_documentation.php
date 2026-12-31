<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->renameTableIfExists('kehalian', 'majors');
        $this->renameTableIfExists('berita', 'posts');
        $this->renameTableIfExists('prestasi', 'achievements');
        $this->renameTableIfExists('gallery_items', 'galleries');

        Schema::table('users', function (Blueprint $table) {
            foreach (['role', 'email_verified_at', 'remember_token'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('school_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('school_profiles', 'history')) {
                $table->dropColumn('history');
            }
            if (Schema::hasColumn('school_profiles', 'logo_path') && ! Schema::hasColumn('school_profiles', 'logo')) {
                $table->renameColumn('logo_path', 'logo');
            }
            if (! Schema::hasColumn('school_profiles', 'description')) {
                $table->text('description')->after('logo');
            }
            if (! Schema::hasColumn('school_profiles', 'principal_photo')) {
                $table->string('principal_photo')->after('principal_name');
            }
        });

        Schema::table('majors', function (Blueprint $table) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                if (collect(Schema::getForeignKeys('majors'))->contains(fn (array $key) => in_array('created_by', $key['columns'], true))) {
                    $table->dropForeign(['created_by']);
                }
                if (collect(Schema::getIndexes('majors'))->contains(fn (array $index) => $index['name'] === 'kehalian_slug_unique')) {
                    $table->dropUnique('kehalian_slug_unique');
                }
                $table->dropColumn(['created_by', 'slug', 'is_active']);
            }
            $table->renameColumn('image_path', 'image');
        });

        Schema::table('facilities', function (Blueprint $table) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->dropForeign(['created_by']);
                $table->dropUnique(['slug']);
                $table->dropColumn(['created_by', 'slug', 'is_active']);
            }
            $table->renameColumn('image_path', 'image');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->renameColumn('created_by', 'user_id');
            $table->dropColumn('excerpt');
            $table->renameColumn('body', 'content');
            $table->renameColumn('image_path', 'thumbnail');
        });

        Schema::table('achievements', function (Blueprint $table) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->dropForeign(['created_by']);
                $table->dropColumn(['created_by', 'is_published']);
            }
            $table->renameColumn('image_path', 'image');
        });

        Schema::table('admissions', function (Blueprint $table) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->dropForeign(['created_by']);
                $table->dropColumn(['created_by', 'academic_year', 'requirements', 'registration_url']);
            }
            $table->renameColumn('registration_start_date', 'start_date');
            $table->renameColumn('registration_end_date', 'end_date');
        });

        Schema::table('galleries', function (Blueprint $table) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->dropForeign('gallery_items_created_by_foreign');
                $table->dropColumn(['created_by', 'media_type', 'is_published']);
            }
            $table->renameColumn('caption', 'description');
            $table->renameColumn('media_source', 'image');
        });

        DB::table('school_profiles')->whereNull('address')->update(['address' => '']);
        DB::table('school_profiles')->whereNull('phone')->update(['phone' => '']);
        DB::table('school_profiles')->whereNull('email')->update(['email' => '']);
        DB::table('school_profiles')->whereNull('logo')->update(['logo' => '']);
        DB::table('school_profiles')->whereNull('description')->update(['description' => '']);
        DB::table('school_profiles')->whereNull('vision')->update(['vision' => '']);
        DB::table('school_profiles')->whereNull('mission')->update(['mission' => '']);
        DB::table('school_profiles')->whereNull('principal_name')->update(['principal_name' => '']);
        DB::table('school_profiles')->whereNull('principal_photo')->update(['principal_photo' => '']);
        DB::table('majors')->whereNull('description')->update(['description' => '']);
        DB::table('majors')->whereNull('image')->update(['image' => '']);
        DB::table('facilities')->whereNull('description')->update(['description' => '']);
        DB::table('facilities')->whereNull('image')->update(['image' => '']);
        DB::table('posts')->whereNull('user_id')->update(['user_id' => DB::table('users')->min('id')]);
        DB::table('posts')->whereNull('thumbnail')->update(['thumbnail' => '']);
        DB::table('posts')->whereNull('published_at')->update(['published_at' => DB::raw('created_at')]);
        DB::table('achievements')->whereNull('description')->update(['description' => '']);
        DB::table('achievements')->whereNull('image')->update(['image' => '']);
        DB::table('admissions')->whereNull('description')->update(['description' => '']);
        DB::table('galleries')->whereNull('description')->update(['description' => '']);
        DB::table('galleries')->whereNull('image')->update(['image' => '']);

        Schema::table('users', function (Blueprint $table) {
            $table->string('name', 255)->change();
            $table->string('email', 255)->change();
            $table->string('password', 255)->change();
        });

        Schema::table('school_profiles', function (Blueprint $table) {
            $table->string('school_name', 255)->change();
            $table->text('address')->change();
            $table->string('phone', 20)->change();
            $table->string('email', 255)->change();
            $table->string('logo', 255)->change();
            $table->text('description')->change();
            $table->text('vision')->change();
            $table->text('mission')->change();
            $table->string('principal_name', 255)->change();
            $table->string('principal_photo', 255)->change();
        });

        Schema::table('majors', function (Blueprint $table) {
            $table->string('name', 255)->change();
            $table->text('description')->change();
            $table->string('image', 255)->change();
        });

        Schema::table('facilities', function (Blueprint $table) {
            $table->string('name', 255)->change();
            $table->text('description')->change();
            $table->string('image', 255)->change();
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->string('title', 255)->change();
            $table->string('slug', 255)->change();
            $table->string('type', 30)->change();
            $table->longText('content')->change();
            $table->string('thumbnail', 255)->change();
            $table->string('status', 20)->change();
            $table->timestamp('published_at')->nullable()->change();
        });

        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            Schema::table('posts', function (Blueprint $table) {
                $table->dropForeign('posts_created_by_foreign');
                $table->unsignedBigInteger('user_id')->nullable(false)->change();
            });

            Schema::table('posts', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            });
        }

        Schema::table('achievements', function (Blueprint $table) {
            $table->string('title', 255)->change();
            $table->text('description')->change();
            $table->string('image', 255)->change();
        });

        Schema::table('admissions', function (Blueprint $table) {
            $table->string('title', 255)->change();
            $table->text('description')->change();
            $table->string('status', 20)->change();
        });

        Schema::table('galleries', function (Blueprint $table) {
            $table->string('title', 255)->change();
            $table->text('description')->change();
            $table->string('image', 255)->change();
        });

        Schema::create('admission_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_id')->constrained('admissions')->cascadeOnDelete();
            $table->foreignId('major_id')->constrained('majors')->restrictOnDelete();
            $table->string('applicant_name');
            $table->string('nisn', 20);
            $table->string('birth_place', 100);
            $table->date('birth_date');
            $table->string('gender', 20);
            $table->string('email');
            $table->string('phone', 20);
            $table->text('address');
            $table->string('origin_school');
            $table->string('status', 30);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_applications');

        Schema::table('galleries', function (Blueprint $table) {
            $table->renameColumn('image', 'media_source');
            $table->renameColumn('description', 'caption');
            $table->boolean('is_published')->default(true);
            $table->string('media_type', 10)->default('foto');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
        });

        Schema::table('admissions', function (Blueprint $table) {
            $table->renameColumn('start_date', 'registration_start_date');
            $table->renameColumn('end_date', 'registration_end_date');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('academic_year', 9)->nullable();
            $table->longText('requirements')->nullable();
            $table->string('registration_url')->nullable();
        });

        Schema::table('achievements', function (Blueprint $table) {
            $table->renameColumn('image', 'image_path');
            $table->boolean('is_published')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->renameColumn('thumbnail', 'image_path');
            $table->renameColumn('content', 'body');
            $table->text('excerpt')->nullable();
            $table->renameColumn('user_id', 'created_by');
        });

        Schema::table('facilities', function (Blueprint $table) {
            $table->renameColumn('image', 'image_path');
            $table->boolean('is_active')->default(true);
            $table->string('slug', 180)->nullable()->unique();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
        });

        Schema::table('majors', function (Blueprint $table) {
            $table->renameColumn('image', 'image_path');
            $table->boolean('is_active')->default(true);
            $table->string('slug', 180)->nullable()->unique();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
        });

        Schema::table('school_profiles', function (Blueprint $table) {
            $table->dropColumn(['description', 'principal_photo']);
            $table->renameColumn('logo', 'logo_path');
            $table->text('history')->nullable();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('admin');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
        });

        $this->renameTableIfExists('galleries', 'gallery_items');
        $this->renameTableIfExists('achievements', 'prestasi');
        $this->renameTableIfExists('posts', 'berita');
        $this->renameTableIfExists('majors', 'kehalian');
    }

    private function renameTableIfExists(string $from, string $to): void
    {
        if (Schema::hasTable($from) && ! Schema::hasTable($to)) {
            Schema::rename($from, $to);
        }
    }
};
