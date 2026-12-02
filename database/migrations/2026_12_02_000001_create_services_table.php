<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->string('id', 16)->primary();
            $table->string('kode', 16);
            $table->string('slug', 64)->unique();
            $table->string('name');
            $table->string('short_name', 64);
            $table->string('letter_title');
            $table->string('letter_code', 16);
            $table->text('description')->nullable();
            $table->string('updated_at_label', 32)->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('service_requirements', function (Blueprint $table) {
            $table->id();
            $table->string('req_key', 32)->nullable();
            $table->string('service_id', 16);
            $table->string('label');
            $table->boolean('required')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('service_id')
                ->references('id')
                ->on('services')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requirements');
        Schema::dropIfExists('services');
    }
};
