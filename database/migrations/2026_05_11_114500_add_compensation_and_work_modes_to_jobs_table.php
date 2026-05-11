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
        Schema::table('jobs', function (Blueprint $table) {
            $table->unsignedInteger('salary_min')->nullable()->after('application_url');
            $table->unsignedInteger('salary_max')->nullable()->after('salary_min');
            $table->string('job_type', 20)->default('on_site')->after('salary_max');
            $table->string('employment_type', 20)->default('full_time')->after('job_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropColumn([
                'salary_min',
                'salary_max',
                'job_type',
                'employment_type',
            ]);
        });
    }
};
