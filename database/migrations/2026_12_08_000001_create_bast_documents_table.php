<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bast_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pledge_id')->unique()->constrained('pledges')->cascadeOnDelete();
            $table->foreignId('evidence_file_id')->nullable()->constrained('evidence_files')->nullOnDelete();
            $table->string('bast_number', 60)->unique();
            $table->date('handover_date');
            $table->string('handover_location', 255);
            $table->string('donor_representative', 255);
            $table->string('donor_organization', 255)->nullable();
            $table->string('school_representative', 255);
            $table->string('school_representative_role', 120)->default('Kepala Sekolah / Perwakilan Sekolah');
            $table->text('item_summary');
            $table->text('condition_notes')->nullable();
            $table->string('verification_code', 64);
            $table->foreignId('generated_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('generated_at');
            $table->timestamps();

            $table->index('bast_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bast_documents');
    }
};
