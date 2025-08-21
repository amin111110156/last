// database/migrations/xxxx_xx_xx_xxxxxx_add_schedule_fields_to_doctors_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddScheduleFieldsToDoctorsTable extends Migration
{
    public function up()
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->time('start_work_time')->nullable()->after('address');
            $table->time('end_work_time')->nullable()->after('start_work_time');
            $table->time('break_start')->nullable()->after('end_work_time');
            $table->time('break_end')->nullable()->after('break_start');
            $table->integer('slot_duration')->default(20)->after('break_end'); // مدة الكشف بالدقائق
            $table->integer('buffer_time')->default(5)->after('slot_duration'); // الفاصل بين الكشوفات
        });
    }

    public function down()
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn(['start_work_time', 'end_work_time', 'break_start', 'break_end', 'slot_duration', 'buffer_time']);
        });
    }
}