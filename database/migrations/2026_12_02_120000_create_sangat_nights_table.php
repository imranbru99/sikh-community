<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sangat_nights', function (Blueprint $table) {
            $table->id();
            $table->string('gathering_name');
            $table->string('gurdwara_name');
            $table->date('meets_on')->nullable();
            $table->string('theme_name');
            $table->unsignedInteger('attended')->default(0);
            $table->boolean('youth')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sangat_nights');
    }
};
