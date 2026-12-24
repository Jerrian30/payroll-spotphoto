
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eom_scores', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            // Periode penilaian
            $table->unsignedTinyInteger('period_month');
            $table->unsignedSmallInteger('period_year');

            // Penilaian manual Manager (skala 0-100)
            $table->unsignedTinyInteger('quality_score')->default(0);
            $table->unsignedTinyInteger('service_score')->default(0);
            $table->unsignedTinyInteger('initiative_score')->default(0);

            $table->timestamps();

            // Satu penilaian per karyawan setiap bulan
            $table->unique(
                ['employee_id', 'period_month', 'period_year'],
                'eom_employee_period_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eom_scores');
    }
};
