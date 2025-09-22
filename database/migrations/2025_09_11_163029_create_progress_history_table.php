<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('progress_history', function (Blueprint $table) {
            $table->id();
            $table->integer('total_progress');
            $table->timestamp('created_at')->useCurrent(); // Ganti dari recorded_at ke created_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('progress_history');
    }
};
