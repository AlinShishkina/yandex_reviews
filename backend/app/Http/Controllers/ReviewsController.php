<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ReviewsController extends Controller
{
    
    public function __construct()
    {
        $this->middleware('auth');
    }

   
    public function index(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $setting = $user->yandexSetting;

        if (!$setting || !$setting->yandex_url) {
            return response()->json(['message' => 'Yandex URL not set'], 400);
        }

        // вытаскиваем данные из апи
        $orgData = $this->tryFetchRealMetadata($setting->yandex_url);

        
        $totalReviews = $orgData['reviews_count'] ?? 2290;
        $avgRating = $orgData['rating'] ?? 4.7;

        //  демо-отзывы 
        $reviews = $this->generateMockReviews($request);

        return response()->json([
            'data' => $reviews['items'],
            'meta' => array_merge($reviews['meta'], [
                'total' => $totalReviews,
                'avg_rating' => $avgRating,
            ])
        ]);
    }

    
    private function tryFetchRealMetadata(string $url): ?array
    {
        $orgId = $this->extractOrganizationId($url);
        if (!$orgId) {
            Log::warning('Could not extract organization ID from URL', ['url' => $url]);
            return null;
        }

        $apiKey = env('YANDEX_API_KEY');
        if (!$apiKey) {
            Log::error('YANDEX_API_KEY not set in .env');
            return null;
        }

        try {
            $response = Http::timeout(5)->get('https://search-maps.yandex.ru/v1/', [
                'apikey' => $apiKey,
                'text' => $orgId,
                'lang' => 'ru_RU',
                'type' => 'biz',
                'results' => 1,
            ]);

            if (!$response->successful()) {
                Log::error('Yandex API error', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return null;
            }

            $data = $response->json();
            $company = $data['features'][0]['properties']['CompanyMetaData'] ?? null;

            if (!$company) {
                Log::error('Yandex API response missing CompanyMetaData', ['response' => $data]);
                return null;
            }

            return [
                'rating' => $company['rating'] ?? null,
                'reviews_count' => $company['reviews'] ?? null,
            ];
        } catch (\Exception $e) {
            Log::error('Exception while calling Yandex API: ' . $e->getMessage());
            return null;
        }
    }

    
    private function extractOrganizationId(string $url): ?string
    {
        if (preg_match('#/org/[^/]+/(\d+)#', $url, $matches)) {
            return $matches[1];
        }
        return null;
    }

    
    private function generateMockReviews(Request $request): array
    {
        $perPage = 5;
        $page = $request->get('page', 1);
        $sort = $request->get('sort', 'desc');

        $allReviews = [];
        for ($i = 0; $i < 100; $i++) {
            $allReviews[] = [
                'id' => $i + 1,
                'author' => $this->randomName(),
                'phone' => $this->randomPhone(),
                'rating' => rand(4, 5),
                'text' => $this->randomText(),
                'date' => now()->subDays(rand(0, 365))->format('d.m.Y H:i'),
                'branch' => 'Филиал ' . rand(1, 3),
            ];
        }

        usort($allReviews, function ($a, $b) use ($sort) {
            $dateA = strtotime(str_replace('.', '-', $a['date']));
            $dateB = strtotime(str_replace('.', '-', $b['date']));
            return $sort === 'desc' ? $dateB - $dateA : $dateA - $dateB;
        });

        $total = count($allReviews);
        $offset = ($page - 1) * $perPage;
        $items = array_slice($allReviews, $offset, $perPage);

        return [
            'items' => $items,
            'meta' => [
                'current_page' => $page,
                'last_page' => ceil($total / $perPage),
                'per_page' => $perPage,
            ],
        ];
    }

    private function randomName(): string
    {
        $names = ['Алексей', 'Мария', 'Дмитрий', 'Елена', 'Сергей', 'Анна', 'Иван', 'Ольга'];
        return $names[array_rand($names)];
    }

    private function randomPhone(): string
    {
        return '+7 ' . rand(900, 999) . ' ' . rand(100, 999) . ' ' . rand(10, 99) . ' ' . rand(10, 99);
    }

    private function randomText(): string
    {
        $texts = [
            'Отличное место, очень понравилось обслуживание!',
            'Хорошая атмосфера, вкусная кухня. Рекомендую.',
            'Были первый раз, всё на высшем уровне.',
            'Немного шумно, но в целом неплохо.',
            'Обслуживание оставляет желать лучшего, но еда вкусная.',
        ];
        return $texts[array_rand($texts)];
    }
}