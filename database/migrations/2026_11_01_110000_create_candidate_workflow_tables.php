<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('jobs') && Schema::hasColumn('jobs', 'queue') && ! Schema::hasTable('queue_jobs')) {
            Schema::rename('jobs', 'queue_jobs');
        }

        if (! Schema::hasTable('companies')) {
            Schema::create('companies', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('name');
                $table->string('logo', 500)->nullable();
                $table->string('address')->nullable();
                $table->string('status', 32)->default('approved');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('job_categories')) {
            Schema::create('job_categories', function (Blueprint $table): void {
                $table->id();
                $table->string('name', 100)->unique();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('jobs')) {
            Schema::create('jobs', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('company_id')->constrained()->cascadeOnDelete();
                $table->foreignId('category_id')->nullable()->constrained('job_categories')->nullOnDelete();
                $table->string('title');
                $table->text('description');
                $table->text('requirements')->nullable();
                $table->text('benefits')->nullable();
                $table->decimal('salary_min', 15, 2)->nullable();
                $table->decimal('salary_max', 15, 2)->nullable();
                $table->string('location')->nullable();
                $table->string('experience', 100)->nullable();
                $table->string('employment_type', 32)->default('full_time');
                $table->date('deadline')->nullable();
                $table->string('status', 32)->default('approved');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('cvs')) {
            Schema::create('cvs', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
                $table->string('file_name');
                $table->string('file_path', 500);
                $table->string('file_type', 100)->nullable();
                $table->unsignedBigInteger('file_size')->nullable();
                $table->boolean('is_default')->default(false);
                $table->longText('builder_data')->nullable();
                $table->timestamps();
            });
        } elseif (! Schema::hasColumn('cvs', 'builder_data')) {
            Schema::table('cvs', function (Blueprint $table): void {
                $table->longText('builder_data')->nullable();
            });
        }

        if (! Schema::hasTable('applications')) {
            Schema::create('applications', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('job_id')->constrained()->cascadeOnDelete();
                $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
                $table->foreignId('cv_id')->constrained('cvs');
                $table->text('cover_letter')->nullable();
                $table->string('applicant_name')->nullable();
                $table->string('applicant_email')->nullable();
                $table->string('applicant_phone', 30)->nullable();
                $table->string('applicant_address')->nullable();
                $table->string('status', 32)->default('pending');
                $table->timestamp('applied_at')->useCurrent();
                $table->timestamps();
                $table->unique(['job_id', 'candidate_id']);
            });
        } else {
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

        if (! Schema::hasTable('saved_jobs')) {
            Schema::create('saved_jobs', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
                $table->foreignId('job_id')->constrained()->cascadeOnDelete();
                $table->timestamp('created_at')->useCurrent();
                $table->unique(['candidate_id', 'job_id']);
            });
        }

        if (! Schema::hasTable('interviews')) {
            Schema::create('interviews', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('application_id')->constrained()->cascadeOnDelete();
                $table->dateTime('scheduled_at');
                $table->string('type', 20)->default('online');
                $table->string('location', 500)->nullable();
                $table->string('meeting_url', 500)->nullable();
                $table->text('notes')->nullable();
                $table->string('status', 20)->default('scheduled');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('type', 50);
                $table->string('title');
                $table->text('message');
                $table->string('reference_type', 50)->nullable();
                $table->unsignedBigInteger('reference_id')->nullable();
                $table->boolean('is_read')->default(false);
                $table->timestamp('created_at')->useCurrent();
            });
        }

        if (! Schema::hasTable('candidate_preferences')) {
            Schema::create('candidate_preferences', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('candidate_id')->unique()->constrained()->cascadeOnDelete();
                $table->json('settings')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Workflow data can exist before Laravel migrations are enabled; preserve it on rollback.
    }
};
