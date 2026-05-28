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
        Schema::create('jokes', function (Blueprint $table) {
            $table->comment('Шутки');

            $table->id();

            $table->unsignedBigInteger('external_id')
                ->unique()
                ->comment('ID шутки из внешнего API');

            $table->string('type')
                ->comment('Тип шутки');

            $table->text('setup')
                ->comment('Начало шутки');

            $table->text('punchline')
                ->comment('Концовка шутки');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jokes');
    }
};
