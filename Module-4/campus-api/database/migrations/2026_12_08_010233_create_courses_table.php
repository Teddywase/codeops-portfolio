<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained()->restrictOnDelete();
            $table->string('code', 20);
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->smallInteger('credit_hours');
            $table->integer('capacity');
            $table->string('status', 20)->default('active')->index();
            $table->timestampTz('registration_starts_at')->nullable();
            $table->timestampTz('registration_ends_at')->nullable();
            $table->timestampsTz();

            $table->unique(['department_id', 'code']);
            $table->index('department_id');

            DB::statement('ALTER TABLE courses ADD CONSTRAINT courses_credit_hours_check CHECK (credit_hours BETWEEN 1 AND 12)');
            DB::statement('ALTER TABLE courses ADD CONSTRAINT courses_capacity_check CHECK (capacity > 0)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};