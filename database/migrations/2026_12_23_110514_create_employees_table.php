
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            // Identitas karyawan
            $table->string('employee_code')->unique();
            $table->string('name');

            // Relasi unit bisnis dan jabatan
            $table->foreignId('business_unit_id')
                ->constrained('business_units')
                ->restrictOnDelete();

            $table->foreignId('position_id')
                ->constrained('positions')
                ->restrictOnDelete();

            // Tarif gaji harian
            $table->unsignedBigInteger('weekday_rate')->default(0);
            $table->unsignedBigInteger('weekend_rate')->default(0);

            // Status karyawan
            $table->enum('status', ['active', 'inactive'])
                ->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
