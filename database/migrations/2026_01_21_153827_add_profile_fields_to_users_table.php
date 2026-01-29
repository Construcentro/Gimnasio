<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('weight', 5, 2)->nullable()->after('phone'); // Peso en kg
            $table->decimal('height', 5, 2)->nullable()->after('weight'); // Estatura en cm o m
            $table->date('birth_date')->nullable()->after('height');
            $table->string('emergency_contact')->nullable()->after('birth_date');
            $table->string('emergency_phone')->nullable()->after('emergency_contact');
            $table->text('medical_conditions')->nullable()->after('emergency_phone');
            $table->string('gender')->nullable()->after('medical_conditions');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'weight',
                'height',
                'birth_date',
                'emergency_contact',
                'emergency_phone',
                'medical_conditions',
                'gender'
            ]);
        });
    }
};
