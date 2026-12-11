<?php

namespace App\Services;

use GuzzleHttp\Psr7\Response as Psr7Response;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class OTicketApi
{
    public function issueToken(array $credentials): Response
    {
        return $this->request()->post('/api/v1/auth/token', $credentials);
    }

    public function get(string $path, array $query = []): Response
    {
        $token = session('api_token');

        if (! is_string($token) || $token === '') {
            return $this->authenticatedRequest()->get('/api/v1'.$path, $query);
        }

        $cacheKey = $this->cacheKey($token, $path, $query);
        $cached = Cache::get($cacheKey);

        if (is_array($cached) && isset($cached['status'], $cached['body'])) {
            return new Response(new Psr7Response(
                (int) $cached['status'],
                is_array($cached['headers'] ?? null) ? $cached['headers'] : ['Content-Type' => 'application/json'],
                (string) $cached['body'],
            ));
        }

        $response = $this->authenticatedRequest()->get('/api/v1'.$path, $query);

        if ($response->successful()) {
            Cache::put($cacheKey, [
                'status' => $response->status(),
                'headers' => $response->headers(),
                'body' => $response->body(),
            ], now()->addSeconds(60));
        }

        return $response;
    }

    public function post(string $path, array $data = []): Response
    {
        $response = $this->authenticatedRequest()->post('/api/v1'.$path, $data);
        $this->invalidateCache(session('api_token'));

        return $response;
    }

    public function postMultipart(string $path, array $data, ?UploadedFile $file = null): Response
    {
        $response = $this->sendMultipart('POST', $path, $data, $file);
        $this->invalidateCache(session('api_token'));

        return $response;
    }

    public function patch(string $path, array $data = []): Response
    {
        $response = $this->authenticatedRequest()->patch('/api/v1'.$path, $data);
        $this->invalidateCache(session('api_token'));

        return $response;
    }

    public function patchMultipart(string $path, array $data, ?UploadedFile $file = null): Response
    {
        $response = $this->sendMultipart('PATCH', $path, $data, $file);
        $this->invalidateCache(session('api_token'));

        return $response;
    }

    public function delete(string $path, string $token): Response
    {
        $response = $this->request($token)->delete('/api/v1'.$path);
        $this->invalidateCache($token);

        return $response;
    }

    private function authenticatedRequest(): PendingRequest
    {
        return $this->request(session('api_token'));
    }

    private function request(?string $token = null): PendingRequest
    {
        $request = Http::baseUrl(rtrim((string) config('services.oticket_api.url'), '/'))
            ->acceptJson()
            ->timeout(10);

        return $token === null ? $request : $request->withToken($token);
    }

    private function sendMultipart(string $method, string $path, array $data, ?UploadedFile $file): Response
    {
        $request = $this->authenticatedRequest();
        if ($file !== null) {
            $request = $request->timeout(30);
            $request = $request->attach('cover_image', $file->get(), $file->getClientOriginalName());
        }

        $fields = $this->flattenFields($data);
        if ($method === 'PATCH') {
            $fields['_method'] = 'PATCH';
        }

        return $request->post('/api/v1'.$path, $fields);
    }

    /**
     * @param  array<string|int, mixed>  $data
     * @return array<string, mixed>
     */
    private function flattenFields(array $data, string $prefix = ''): array
    {
        $fields = [];

        foreach ($data as $key => $value) {
            $name = $prefix === '' ? (string) $key : $prefix.'['.$key.']';
            if (is_array($value)) {
                $fields += $this->flattenFields($value, $name);

                continue;
            }

            $fields[$name] = is_bool($value) ? (int) $value : $value;
        }

        return $fields;
    }

    private function cacheKey(string $token, string $path, array $query): string
    {
        $version = (int) Cache::get($this->versionKey($token), 1);

        return 'oticket_api:'.sha1($token).':v'.$version.':'.sha1($path.'|'.json_encode($query));
    }

    private function invalidateCache(mixed $token): void
    {
        if (! is_string($token) || $token === '') {
            return;
        }

        $versionKey = $this->versionKey($token);
        $next = ((int) Cache::get($versionKey, 1)) + 1;
        Cache::put($versionKey, $next, now()->addHours(12));
    }

    private function versionKey(string $token): string
    {
        return 'oticket_api_ver:'.sha1($token);
    }
}
