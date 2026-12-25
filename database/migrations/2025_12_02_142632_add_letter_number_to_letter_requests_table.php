<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLetterNumberToLetterRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('letter_requests', function (Blueprint $table) {
            $table->string('letter_number')->nullable()->unique()->after('status');
            $table->integer('sequence_number')->nullable()->after('letter_number');
            $table->string('email')->nullable()->after('ktp_number');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('letter_requests', function (Blueprint $table) {
            $table->dropColumn(['letter_number', 'sequence_number', 'email']);
        });
    }
}
