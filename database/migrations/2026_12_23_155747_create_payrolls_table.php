
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                ->constrained()
                ->restrictOnDelete();

            // Periode payroll
            $table->unsignedTinyInteger('period_month');
            $table->unsignedSmallInteger('period_year');

            // Perhitungan weekday
            $table->unsignedSmallInteger('weekday_total_days')->default(0);
            $table->unsignedSmallInteger('weekday_holidays')->default(0);
            $table->unsignedSmallInteger('weekday_paid_days')->default(0);
            $table->unsignedBigInteger('weekday_rate')->default(0);
            $table->unsignedBigInteger('weekday_total')->default(0);

            // Perhitungan weekend
            $table->unsignedSmallInteger('weekend_total_days')->default(0);
            $table->unsignedSmallInteger('weekend_holidays')->default(0);
            $table->unsignedSmallInteger('weekend_paid_days')->default(0);
            $table->unsignedBigInteger('weekend_rate')->default(0);
            $table->unsignedBigInteger('weekend_total')->default(0);

            // Ringkasan payroll
            $table->unsignedBigInteger('gross_amount')->default(0);
            $table->unsignedBigInteger('deduction_amount')->default(0);
            $table->unsignedBigInteger('net_amount')->default(0);

            // Status payroll
            $table->string('status')->default('draft');

            $table->timestamps();

            // Satu karyawan hanya memiliki satu payroll per periode
            $table->unique(
                ['employee_id', 'period_month', 'period_year'],
                'employee_payroll_period_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
