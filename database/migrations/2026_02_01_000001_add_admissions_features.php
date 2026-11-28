<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->text('brief')->nullable();
            $table->text('process')->nullable();
            $table->text('outcome')->nullable();
            $table->text('videos')->nullable();
            $table->string('layout', 20)->default('stack');
            $table->string('visibility', 20)->default('public');   // public | unlisted | draft
            $table->string('share_token', 40)->nullable()->unique();
            $table->string('access_password')->nullable();
            $table->string('cover_thumb')->nullable();
        });

        DB::table('projects')->where('is_published', false)->update(['visibility' => 'draft']);

        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('is_published');
        });

        Schema::table('project_images', function (Blueprint $table) {
            $table->string('thumb_path')->nullable();
            $table->string('alt')->nullable();
            $table->string('kind', 10)->default('final');          // final | process
        });

        Schema::create('entries', function (Blueprint $table) {
            $table->id();
            $table->string('section', 20);                          // award | education | experience | quote
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('period')->nullable();
            $table->text('body')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('page_views', function (Blueprint $table) {
            $table->id();
            $table->string('path');
            $table->string('label')->nullable();
            $table->date('viewed_on');
            $table->unsignedInteger('count')->default(0);
            $table->unique(['path', 'viewed_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views');
        Schema::dropIfExists('entries');
        Schema::table('project_images', fn (Blueprint $t) => $t->dropColumn(['thumb_path', 'alt', 'kind']));
        Schema::table('projects', function (Blueprint $t) {
            $t->boolean('is_published')->default(true);
            $t->dropColumn(['brief', 'process', 'outcome', 'videos', 'layout', 'visibility', 'share_token', 'access_password', 'cover_thumb']);
        });
    }
};
