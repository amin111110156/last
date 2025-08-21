<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('lab_test_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_test_id')->constrained()->onDelete('cascade');
            $table->string('file_path');
            $table->string('original_name')->nullable();
            $table->timestamps();
        });

        Schema::table('lab_tests', function (Blueprint $table) {
            $table->dropColumn('result_file');
        });
    }

    public function down()
    {
        Schema::table('lab_tests', function (Blueprint $table) {
            $table->string('result_file')->nullable()->after('result');
        });
        Schema::dropIfExists('lab_test_files');
    }
};
