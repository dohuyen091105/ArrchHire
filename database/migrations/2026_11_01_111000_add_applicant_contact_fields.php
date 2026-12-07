<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table): void {
            if (! Schema::hasColumn('applications', 'applicant_name')) {
                $table->string('applicant_name')->nullable();
            }
            if (! Schema::hasColumn('applications', 'applicant_email')) {
                $table->string('applicant_email')->nullable();
            }
            if (! Schema::hasColumn('applications', 'applicant_phone')) {
                $table->string('applicant_phone', 30)->nullable();
            }
            if (! Schema::hasColumn('applications', 'applicant_address')) {
                $table->string('applicant_address')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Preserve applicant contact details if migrations are rolled back.
    }
};
