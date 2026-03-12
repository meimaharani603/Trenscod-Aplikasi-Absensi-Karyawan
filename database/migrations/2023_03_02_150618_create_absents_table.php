<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('absents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->date('tanggal_masuk');
            $table->time('jam_masuk');
            $table->longText('lokasi_masuk');
            $table->text('longitude_masuk');
            $table->text('latitude_masuk');
            $table->longText('foto_masuk')->nullable();
            $table->date('tanggal_pulang')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->longText('lokasi_pulang')->nullable();
            $table->longText('foto_pulang')->nullable();
            $table->text('longitude_pulang')->nullable();
            $table->text('latitude_pulang')->nullable();
            $table->enum('status', ['Baik','Kurang','Telat', 'Alpha']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('absents');
    }
};
