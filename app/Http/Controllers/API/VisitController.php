<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\VisitStoreRequest;
use App\Http\Resources\VisitCityResource;
use App\Http\Resources\VisitHourResource;
use App\Services\VisitService;
use Illuminate\Http\JsonResponse;

class VisitController extends Controller
{
    public function __construct(protected VisitService $visitService)
    {
    }

    /**
     * Принимает данные посещение с фронтенда
     * получает IP пользователя и передаёт всё в сервис,
     * где происходит бизнес-логика сохранения.
     *
     * @param VisitStoreRequest $request
     * @param VisitService $visitService
     * @return JsonResponse
     */
    public function store(VisitStoreRequest $request, VisitService $visitService): JsonResponse
    {
        $visitService->store(
            data: $request->validated(),
            ip: $request->ip()
        );

        return response()->json([], 201);
    }

    /**
     * Возвращает статистику посещений.
     *
     * @return JsonResponse
     */
    public function stats()
    {
        $visits = $this->visitService->getStats();

        return response()->json([
            'hours'  => VisitHourResource::collection($visits['hours']),
            'cities' => VisitCityResource::collection($visits['cities']),
        ]);
    }
}
