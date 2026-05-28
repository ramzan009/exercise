<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->comment('Хранения информации о посещениях сайта');

            $table->id();

            $table->string('ip')
                ->comment('IP-адрес посетителя');

            $table->string('city')
                ->nullable()
                ->comment('Город посетителя');

            $table->text('user_agent')
                ->comment('Полная строка User-Agent браузера');

            $table->string('url')
                ->comment('URL страницы, которую посетил пользователь');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
