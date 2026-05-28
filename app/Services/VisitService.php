<?php

namespace App\Services;

use App\Models\Visit;
use Illuminate\Support\Facades\Http;

class VisitService
{
    /**
     * Сохраняет посещение пользователя в БД.
     *
     * @param array $data
     * @param string $ip
     * @return void
     */
    public function store(array $data, string $ip): void
    {
        Visit::query()->create([
            'ip'         => $ip,
            'city'       => null,
            'user_agent' => $data['user_agent'],
            'url'        => $data['url'],
        ]);
    }

    /**
     * Определяет город по IP адресу через GeoIP API.
     *
     * @param string $ip
     * @return string|null
     */
    public function detectCity(string $ip): ?string
    {
        try {
            if (in_array($ip, ['127.0.0.1', '::1'])) {
                return 'Mountain View';
            }

            $response = Http::timeout(2)->get("https://ipapi.co/{$ip}/json/");

            if ($response->failed()) {
                return null;
            }

            $data = $response->json();

            if (!empty($data['error'])) {
                return null;
            }

            return $data['city'] ?? null;

        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Возвращает статистику посещений по часам и городам.
     *
     * @return array
     */
    public function getStats(): array
    {
        $hours = Visit::query()
            ->selectRaw('HOUR(created_at) as hour, COUNT(DISTINCT ip) as total')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        $cities = Visit::query()
            ->selectRaw('city, count(*) as total')
            ->groupBy('city')
            ->get();

        return [
            'hours'  => $hours,
            'cities' => $cities,
        ];
    }
}
