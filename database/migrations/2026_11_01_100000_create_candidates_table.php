<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('candidates')) {
            Schema::create('candidates', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                $table->string('full_name', 150);
                $table->string('phone', 20)->nullable();
                $table->date('date_of_birth')->nullable();
                $table->string('gender', 20)->nullable();
                $table->string('city', 32)->nullable();
                $table->string('address')->nullable();
                $table->string('avatar', 500)->nullable();
                $table->text('bio')->nullable();
                $table->string('job_title', 150)->nullable();
                $table->timestamps();
            });

            return;
        }

        $columns = Schema::getColumnListing('candidates');

        Schema::table('candidates', function (Blueprint $table) use ($columns): void {
            if (! in_array('job_title', $columns, true)) {
                $table->string('job_title', 150)->nullable();
            }

            if (! in_array('city', $columns, true)) {
                $table->string('city', 32)->nullable();
            }
        });
    }

    public function down(): void
    {
        // Candidate records may already exist in databases imported from the legacy SQL dump.
    }
};
