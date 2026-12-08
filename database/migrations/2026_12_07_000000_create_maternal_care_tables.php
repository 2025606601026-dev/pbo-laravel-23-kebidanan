<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mothers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('national_id', 32)->nullable()->unique();
            $table->date('date_of_birth')->nullable();
            $table->string('phone', 30)->nullable();
            $table->text('address')->nullable();
            $table->string('blood_type', 3)->nullable();
            $table->unsignedTinyInteger('gravida')->default(1);
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('antenatal_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mother_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->date('visit_date');
            $table->unsignedTinyInteger('gestational_week')->nullable();
            $table->string('blood_pressure', 20)->nullable();
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->text('complaints')->nullable();
            $table->date('next_visit')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('immunization_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mother_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('vaccine_name');
            $table->unsignedTinyInteger('dose')->default(1);
            $table->date('administered_at');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mother_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->dateTime('scheduled_at');
            $table->string('reason');
            $table->string('status')->default('scheduled');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('health_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mother_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('record_type');
            $table->date('recorded_at');
            $table->text('details');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_records');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('immunization_services');
        Schema::dropIfExists('antenatal_visits');
        Schema::dropIfExists('mothers');
    }
};
