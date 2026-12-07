<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table): void {
            if (! Schema::hasColumn('companies', 'email')) {
                $table->string('email')->nullable();
            }
            if (! Schema::hasColumn('companies', 'phone')) {
                $table->string('phone', 40)->nullable();
            }
            if (! Schema::hasColumn('companies', 'website')) {
                $table->string('website')->nullable();
            }
            if (! Schema::hasColumn('companies', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('companies', 'company_size')) {
                $table->string('company_size', 100)->nullable();
            }
            if (! Schema::hasColumn('companies', 'tax_id')) {
                $table->string('tax_id', 32)->nullable();
            }
            if (! Schema::hasColumn('companies', 'verification_status')) {
                $table->string('verification_status', 32)->default('pending');
            }
            if (! Schema::hasColumn('companies', 'business_license_path')) {
                $table->string('business_license_path', 500)->nullable();
            }
            if (! Schema::hasColumn('companies', 'verification_feedback')) {
                $table->text('verification_feedback')->nullable();
            }
        });

        Schema::table('job_categories', function (Blueprint $table): void {
            if (! Schema::hasColumn('job_categories', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('job_categories', 'icon')) {
                $table->string('icon', 50)->nullable();
            }
        });
    }

    public function down(): void
    {
        foreach (['tax_id', 'verification_status', 'business_license_path', 'verification_feedback'] as $column) {
            if (Schema::hasColumn('companies', $column)) {
                Schema::table('companies', function (Blueprint $table) use ($column): void {
                    $table->dropColumn($column);
                });
            }
        }
        if (Schema::hasColumn('job_categories', 'icon')) {
            Schema::table('job_categories', function (Blueprint $table): void {
                $table->dropColumn('icon');
            });
        }
    }
};
