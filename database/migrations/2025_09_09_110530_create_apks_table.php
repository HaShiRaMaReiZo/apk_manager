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
        Schema::create('apks', function (Blueprint $table) {
            $table->id();
            $table->string('app_name');
            $table->string('package_name');
            $table->string('version_name');
            $table->integer('version_code');
            $table->string('file_path');
            $table->string('file_name');
            $table->bigInteger('file_size');
            $table->text('description')->nullable();
            $table->text('release_notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_latest')->default(false);
            $table->integer('download_count')->default(0);
            $table->timestamps();
            
            $table->index(['package_name', 'version_code']);
            $table->index('is_latest');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apks');
    }
};
