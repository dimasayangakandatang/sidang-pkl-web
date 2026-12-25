<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdditionalFieldsToResidentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->string('religion')->nullable()->after('previous_address');
            $table->enum('gender', ['L', 'P'])->nullable()->after('religion'); // L=Laki-laki, P=Perempuan
            $table->string('occupation')->nullable()->after('gender');
            $table->string('email')->nullable()->after('occupation');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->dropColumn(['religion', 'gender', 'occupation', 'email']);
        });
    }
}
