<?php

namespace App\Console\Commands;

use App\Services\JokeService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

#[Signature('app:fetch-jokes')]
#[Description('Получает шутку из внешнего API и сохраняет в базу данных')]
class FetchJokeCommand extends Command
{
    /**
     * @param JokeService $jokeService
     */
    public function __construct(private JokeService $jokeService)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        try {
            Log::info('[Command] Начало сбора шуток');
            $this->jokeService->fetchAndStore();
            $this->info('Шутка сохранена.');

        } catch (\Throwable $e) {
            $this->error('Ошибка при загрузке шуток.');
            Log::error('[Command] Ошибка при сборе шуток', ['exception' => $e]);

            return 1;
        }

        return 0;
    }
}
