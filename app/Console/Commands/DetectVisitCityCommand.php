<?php

namespace App\Console\Commands;

use App\Models\Visit;
use App\Services\VisitService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

#[Signature('visits:detect-city')]
#[Description('Определить город для посещения')]
class DetectVisitCityCommand extends Command
{
    /**
     * @param VisitService $visitService
     * @return void
     */
    public function handle(
        VisitService $visitService
    ): void
    {
        try {
            Log::info('[Command] Начало определение города');

            Visit::query()
                ->whereNull('city')
                ->chunk(100, function ($visits) use ($visitService) {

                    foreach ($visits as $visit) {

                        $city = $visitService->detectCity(
                            $visit->ip
                        );

                        $visit->update([
                            'city' => $city
                        ]);
                    }
                });

            $this->info('Обновлены города');

        } catch (\Exception $e) {
            $this->error('Ошибка при загрузке город.');
            Log::error('[Command] Ошибка при сборе город', ['exception' => $e]);
        }
    }
}
