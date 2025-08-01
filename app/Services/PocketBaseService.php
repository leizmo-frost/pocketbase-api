<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PocketBaseService
{
    protected static string $baseUrl;
    protected static string $authUrl;

    protected static function init(): void
    {
        $baseUrl = rtrim(env('POCKETBASE_URL', 'http://127.0.0.1:8090'), '/');
        $collection = env('POCKETBASE_COLLECTION', 'users');

        self::$baseUrl = "{$baseUrl}/api/collections/{$collection}/records";
        self::$authUrl = "{$baseUrl}/api/collections/{$collection}/auth-with-password";
    }

    public static function fetchAllRecords(): array
    {
        self::init();
        $response = Http::get(self::$baseUrl);
        return $response->json('items') ?? [];
    }

    public static function fetchRecord(string $id): array
    {
        self::init();
        $response = Http::get(self::$baseUrl . "/$id");
        return $response->json() ?? [];
    }

    public static function createRecord(array $data, $file = null): array
    {
        self::init();
        $multipart = self::prepareMultipartData($data, $file);
        $response = Http::attach(...$multipart)->post(self::$baseUrl);
        return $response->json() ?? [];
    }

    public static function updateRecord(string $id, array $data, $file = null): array
    {
        self::init();
        $multipart = self::prepareMultipartData($data, $file);
        $response = Http::attach(...$multipart)->patch(self::$baseUrl . "/$id");
        return $response->json() ?? [];
    }

    public static function deleteRecord(string $id): void
    {
        self::init();
        Http::delete(self::$baseUrl . "/$id");
    }

    public static function authenticate(string $email, string $password): array
    {
        self::init();
        $response = Http::post(self::$authUrl, [
            'identity' => $email,
            'password' => $password,
        ]);
        return $response->json() ?? [];
    }

    private static function prepareMultipartData(array $data, $file = null): array
    {
        $multipart = [];

        foreach ($data as $key => $value) {
            $multipart[] = ['name' => $key, 'contents' => $value];
        }

        if ($file) {
            $multipart[] = [
                'name' => 'cover_image',
                'contents' => fopen($file->getRealPath(), 'r'),
                'filename' => $file->getClientOriginalName()
            ];
        }

        return $multipart;
    }

    public static function testConnection(): array
    {
        self::init();
        try {
            $response = Http::get(rtrim(env('POCKETBASE_URL', 'http://127.0.0.1:8090'), '/'));
            return [
                'status' => $response->successful(),
                'message' => $response->successful() ? 'Connected successfully' : 'Connection failed',
                'code' => $response->status()
            ];
        } catch (\Exception $e) {
            return [
                'status' => false,
                'message' => 'Connection error: ' . $e->getMessage(),
                'code' => 500
            ];
        }
    }

    public static function checkHealth(): bool
    {
        self::init();
        if (!env('POCKETBASE_URL')) {
            return false;
        }
    try {
        $url = rtrim(env('POCKETBASE_URL', 'http://127.0.0.1:8090'), '/') . '/api/health';
        $response = Http::timeout(5)->get($url);

        return $response->successful();
    } catch (\Exception $e) {
        Log::error('PocketBase health check failed: ' . $e->getMessage());
        return false;
    }
   }
}
