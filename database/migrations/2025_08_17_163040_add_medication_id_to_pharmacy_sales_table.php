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
        Schema::table("pharmacy_sales", function (Blueprint $table) {
            $table->unsignedBigInteger("medication_id")->nullable()->after("id");
            $table->foreign("medication_id")->references("id")->on("pharmacy_medications")->onDelete("set null");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table("pharmacy_sales", function (Blueprint $table) {
            $table->dropForeign(["medication_id"]);
            $table->dropColumn("medication_id");
        });
    }
};
