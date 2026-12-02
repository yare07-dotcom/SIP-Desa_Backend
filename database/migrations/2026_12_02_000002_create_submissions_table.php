<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->string('id', 32)->primary();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('service_id', 16);
            $table->string('service_name');
            $table->string('service_short', 64);
            $table->string('applicant_name');
            $table->string('nik', 32);
            $table->string('alamat');
            $table->string('rt_scope', 32)->nullable();
            $table->string('rt_status', 32)->default('Disetujui RT');
            $table->text('rt_note')->nullable();
            $table->text('keperluan');
            $table->string('date_label', 32);
            $table->string('short_date', 32);
            $table->string('letter_number', 64);
            $table->string('status', 32)->default('Diajukan');
            $table->text('note')->nullable();
            $table->string('revision_target_key')->nullable();
            $table->string('signed_at', 64)->nullable();
            $table->string('signed_by')->nullable();
            $table->string('esign_code', 64)->nullable();
            $table->boolean('downloaded')->default(false);
            $table->timestamps();

            $table->foreign('service_id')
                ->references('id')
                ->on('services')
                ->cascadeOnUpdate();
        });

        Schema::create('submission_files', function (Blueprint $table) {
            $table->id();
            $table->string('submission_id', 32);
            $table->string('key', 128);
            $table->string('file_name');
            $table->string('file_path')->nullable();
            $table->string('size', 32)->nullable();
            $table->string('mime_type', 128)->nullable();
            $table->timestamps();

            $table->foreign('submission_id')
                ->references('id')
                ->on('submissions')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_files');
        Schema::dropIfExists('submissions');
    }
};
