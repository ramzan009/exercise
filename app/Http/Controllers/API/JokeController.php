<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\JokeIndexRequest;
use App\Http\Resources\JokeResource;
use App\Services\JokeService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class JokeController extends Controller
{
    /**
     * @param JokeService $jokeService
     */
    public function __construct(
        protected readonly JokeService $jokeService
    )
    {
    }

    /**
     * Получить список шуток.
     *
     * @param JokeIndexRequest $request
     * @return AnonymousResourceCollection
     */
    public function index(JokeIndexRequest $request): AnonymousResourceCollection
    {
        $data = $request->validated();

        $perPage = $data['per_page'] ?? 15;
        $page = $data['page'] ?? 1;

        $jokes = $this->jokeService->getJokes($perPage, $page);

        return JokeResource::collection($jokes);

    }
}
