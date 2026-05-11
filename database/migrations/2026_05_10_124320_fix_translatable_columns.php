<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->text('title')->change();
            $table->text('category')->change();
            $table->renameColumn('image_path', 'image');
            $table->renameColumn('project_url', 'link');
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->text('company')->change();
            $table->text('position')->change();
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('title')->change();
            $table->string('category')->change();
            $table->renameColumn('image', 'image_path');
            $table->renameColumn('link', 'project_url');
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->string('company')->change();
            $table->string('position')->change();
        });
    }
};
