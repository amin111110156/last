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
        Schema::table('pharmacy_medications', function (Blueprint $table) {
            // إضافة حقل معرف الدواء التلقائي
            $table->string('medication_id', 20)->unique()->after('id');
            $table->index('medication_id');
        });

        // إنشاء معرفات تلقائية للأدوية الموجودة
        $medications = DB::table('pharmacy_medications')->get();
        foreach ($medications as $medication) {
            $medicationId = 'MED-' . str_pad($medication->id, 6, '0', STR_PAD_LEFT);
            DB::table('pharmacy_medications')
                ->where('id', $medication->id)
                ->update(['medication_id' => $medicationId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pharmacy_medications', function (Blueprint $table) {
            $table->dropIndex(['medication_id']);
            $table->dropColumn('medication_id');
        });
    }
};
