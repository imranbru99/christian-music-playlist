<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_songs', function (Blueprint $table) {
            $table->id();
            $table->string('song_title');
            $table->date('service_on')->nullable();
            $table->string('song_key');
            $table->string('moment');
            $table->unsignedInteger('order_no')->default(0);
            $table->boolean('rehearsed')->default(false);
            $table->text('chart_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_songs');
    }
};
