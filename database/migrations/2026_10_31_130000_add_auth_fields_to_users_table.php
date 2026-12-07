<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = Schema::getColumnListing('users');

        Schema::table('users', function (Blueprint $table) use ($columns) {
            if (! in_array('name', $columns, true)) {
                $table->string('name')->default('');
            }

            if (! in_array('role', $columns, true)) {
                $table->string('role')->default('candidate');
            }

            if (! in_array('status', $columns, true)) {
                $table->string('status')->default('active');
            }

            if (! in_array('remember_token', $columns, true)) {
                $table->rememberToken();
            }
        });
    }

    public function down(): void
    {
        // Keep identity columns intact because they may predate Laravel migrations.
    }
};
