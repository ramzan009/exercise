<?php

namespace App\Services;

use App\Models\Joke;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;

class JokeService
{
    private const string URL = 'https://official-joke-api.appspot.com/random_joke';

    /**
     * Получаем список шуток с пагинацией.
     *
     * @param int $perPage
     * @param int $page
     * @return LengthAwarePaginator
     */
    public function getJokes(int $perPage = 15, int $page = 1): LengthAwarePaginator
    {
        return Joke::query()
            ->latest()
            ->paginate(perPage: $perPage, page: $page);
    }

    /**
     * Сохранить случайную шутку из API.
     *
     * @return void
     * @throws ConnectionException
     * @throws RequestException
     */
    public function fetchAndStore(): void
    {
        $response = Http::retry(3, 5000)
            ->timeout(30)
            ->get(self::URL);

        $response->throw();

        $data = $response->json();

        Joke::query()->create([
            'external_id' => $data['id'],
            'type'        => $data['type'],
            'setup'       => $data['setup'],
            'punchline'   => $data['punchline']
        ]);
    }

}
