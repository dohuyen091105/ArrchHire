<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE `applications`
                 MODIFY COLUMN `status` ENUM(
                    'pending',
                    'reviewing',
                    'interview',
                    'accepted',
                    'rejected',
                    'withdrawn'
                 ) NOT NULL DEFAULT 'pending'"
            );
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::table('applications')->where('status', 'withdrawn')->update(['status' => 'pending']);
        DB::statement(
            "ALTER TABLE `applications`
             MODIFY COLUMN `status` ENUM(
                'pending',
                'reviewing',
                'interview',
                'accepted',
                'rejected'
             ) NOT NULL DEFAULT 'pending'"
        );
    }
};
