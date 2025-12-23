<?php

namespace App\Http\Controllers\Traits;

use App\Models\Character;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

trait SphinxDocGenerator
{
    public function generateSphinxSourceFiles(): void
    {
        $characters = Character::orderBy('id', 'asc')->get();

        $basePath = rtrim(Controller::JSON_STORAGE_PATH ?? 'private/', '/') . '/';
        $apiRoot = $basePath . 'api/';

        if (!Storage::exists($apiRoot)) {
            Storage::makeDirectory($apiRoot);
        }

        $indexLines = [
            "Dokumentasi API",
            "===============",
            "",
            ".. toctree::",
            "   :maxdepth: 2",
            "   :caption: Daftar Endpoint:",
            ""
        ];

        foreach ($characters as $character) {
            try {
                $this->generateSphinxFileForCharacter($character, false);
                $indexLines[] = "   api/{$character->id}/{$character->id}.rst";

                Log::info("Sleeping for 5 seconds to avoid rate limit...");
                sleep(5);

            } catch (\Throwable $e) {
                Log::warning("Sphinx generate skipped for ID {$character->id}: {$e->getMessage()}");
            }
        }

        $indexContent = implode("\n", $indexLines) . "\n";
        Storage::put($apiRoot . 'index.rst', $indexContent);
    }

    public function generateSphinxFileForCharacter(Character $character, bool $saveJsonFromDb = true): void
    {
        $basePath = rtrim(Controller::JSON_STORAGE_PATH ?? 'private/', '/') . '/';
        $apiDir = $basePath . 'api/' . $character->id . '/';

        if (!Storage::exists($apiDir)) {
            Storage::makeDirectory($apiDir);
        }

        $jsonPath = $apiDir . $character->id . '.json';
        $rstPath  = $apiDir . $character->id . '.rst';

        if ($saveJsonFromDb && !empty($character->request_data)) {
            $rawData = json_decode($character->request_data, true);
            if (json_last_error() === JSON_ERROR_NONE) {

                $targetUrl = $rawData['url'] ?? null;
                $responseData = [];

                if (!empty($targetUrl)) {
                    try {
                        $method = strtoupper($rawData['method'] ?? 'GET');
                        $headers = [];

                        if (!empty($rawData['headers'])) {
                            foreach ($rawData['headers'] as $h) {
                                if (!empty($h['key']) && !empty($h['value'])) {
                                    $headers[$h['key']] = $h['value'];
                                }
                            }
                        }

                        $body = $rawData['body']['raw'] ?? null;

                        $resp = Http::withHeaders($headers)
                            ->withoutVerifying() 
                            ->send($method, $targetUrl, [
                                'body' => $body,
                            ]);
                                                
                        Log::info("DEBUG INTERNAL HIT: Status " . $resp->status());
                        Log::info("DEBUG INTERNAL BODY: " . substr($resp->body(), 0, 200)); 
                        
                        $responseData = [
                            'name' => $rawData['name'] ?? $targetUrl,
                            'status' => $resp->status(),
                            'code' => $resp->status(),
                            'header' => $resp->headers(),
                            'body' => $resp->json() ?? $resp->body(),
                        ];

                    } catch (\Throwable $e) {
                        $responseData = [
                            'name' => $rawData['name'] ?? $targetUrl,
                            'error' => 'Gagal melakukan request: ' . $e->getMessage(),
                        ];
                        Log::error("API request gagal untuk {$targetUrl}: " . $e->getMessage());
                    }
                }

                $jsonData = [
                    'info' => [
                        '_postman_id' => (string) \Illuminate\Support\Str::uuid(),
                        'name' => $rawData['name'] ?? $character->name ?? 'API Collection',
                        'schema' => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json',
                        '_exporter_id' => 'auto-generated',
                    ],
                    'item' => [
                        [
                            'name' => $rawData['name'] ?? $targetUrl ?? "Endpoint {$character->id}",
                            'request' => [
                                'auth' => [
                                    'type' => $rawData['authorization']['type'] ?? 'noauth',
                                    'basic' => $rawData['authorization']['basic'] ?? [],
                                ],
                                'method' => strtoupper($rawData['method'] ?? 'GET'),
                                'header' => $rawData['headers'] ?? [],
                                'body' => $rawData['body'] ?? [],
                                'url' => $targetUrl ?? '',
                            ],
                            'response' => [$responseData],
                        ]
                    ],
                ];

                Storage::put(
                    $jsonPath,
                    json_encode($jsonData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                );
            }
        }

        if (!Storage::exists($jsonPath)) {
            throw new \Exception("JSON file not found at {$jsonPath}");
        }

        $raw = Storage::get($jsonPath);
        $data = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception("Invalid JSON in {$jsonPath}");
        }

        $title = $data['name'] ?? $character->name ?? "API {$character->id}";
        $method = strtolower($data['method'] ?? 'get');
        $url = $data['url'] ?? $title;

        $rst = "{$title}\n" . str_repeat('=', strlen($title)) . "\n\n";
        $rst .= ".. http:{$method}:: {$url}\n\n";

        if (!empty($data['authorization']) && ($data['authorization']['type'] ?? 'no-auth') !== 'no-auth') {
            $authType = ucfirst($data['authorization']['type']);
            $rst .= "   **Authorization:** Membutuhkan ``{$authType}``.\n\n";
        }

        if (!empty($data['params']) && is_array($data['params'])) {
            $rst .= "   **Parameters:**\n\n";
            foreach ($data['params'] as $p) {
                if (!empty($p['enabled'])) {
                    $key = $p['key'] ?? '-';
                    $desc = $p['description'] ?? '-';
                    $val = $p['value'] ?? '-';
                    $rst .= "   :param {$key}: {$desc} (contoh: {$val})\n";
                }
            }
            $rst .= "\n";
        }

        if (!empty($data['headers']) && is_array($data['headers'])) {
            $rst .= "   **Headers:**\n\n";
            foreach ($data['headers'] as $h) {
                if (!empty($h['enabled'])) {
                    $k = $h['key'] ?? '-';
                    $v = $h['value'] ?? '-';
                    $desc = $h['description'] ?? '-';
                    $rst .= "   :header {$k} = {$v} ({$desc})\n";
                }
            }
            $rst .= "\n";
        }

        if (!empty($data['body']) && ($data['body']['mode'] ?? 'none') !== 'none') {
            $rst .= "   **Request Body:**\n\n";
            $mode = $data['body']['mode'];
            if (in_array($mode, ['form-data', 'x-www-form-urlencoded']) && !empty($data['body']['data'])) {
                foreach ($data['body']['data'] as $field) {
                    if (!empty($field['enabled'])) {
                        $rst .= "   :formparameter " . ($field['key'] ?? '-') . " = " . ($field['value'] ?? '-') . " (" . ($field['description'] ?? '-') . ")\n";
                    }
                }
                $rst .= "\n";
            } elseif ($mode === 'raw' && !empty($data['body']['raw'])) {
                $lang = strtolower($data['body']['options']['language'] ?? 'json');
                $rst .= "   .. code-block:: {$lang}\n";
                $rst .= "      :linenos:\n\n";
                foreach (explode("\n", $data['body']['raw']) as $line) {
                    $rst .= "      {$line}\n";
                }
                $rst .= "\n";
            }
        }

        $curlExample = "curl -X " . strtoupper($method) . " \"{$url}\"";
        if (!empty($data['headers']) && is_array($data['headers'])) {
            foreach ($data['headers'] as $h) {
                if (!empty($h['enabled'])) {
                    $curlExample .= " -H \"" . ($h['key'] ?? '') . ": " . ($h['value'] ?? '') . "\"";
                }
            }
        }
        if (!empty($data['body']['raw'])) {
            $curlExample .= " -d '" . $data['body']['raw'] . "'";
        }
        $rst .= "**Contoh curl:**\n\n.. code-block:: bash\n\n   {$curlExample}\n\n";

        try {
            $apiKey = config('services.gemini.key');
            
            if (!empty($apiKey)) {
                Log::info("Calling Gemini for Character ID {$character->id}");

                $prompt = "Anda adalah technical writer. Tugas: Buat dokumentasi bagian 'Respons' dalam format reStructuredText (.rst) berdasarkan JSON API berikut.

                ATURAN WAJIB (JANGAN DILANGGAR):
                1. DILARANG KERAS membuat contoh respon berhasil ataupun error/gagal.
                2. Gunakan format TEMPLATE di bawah ini persis apa adanya.
                3. Berikan HTTP status code sesuai data dari JSON.
                4. Pastikan penulisannya rapi dan lengkap.

                TEMPLATE OUTPUT:
                Response
                --------

                .. rst-class:: response-details

                Response (HTTP_STATUS_CODE_HERE):

                .. code-block:: json

                    (TULIS ULANG JSON BODY DISINI DENGAN RAPI)

                Struktur Data Respons:

                .. list-table::
                    :header-rows: 1

                    * - Field
                        - Tipe
                        - Deskripsi
                    * - (NAMA FIELD)
                        - (TIPE DATA: string/integer/boolean/object/array)
                        - (DESKRIPSI SINGKAT DALAM BAHASA INDONESIA)

                DATA JSON INPUT:
                " . json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

                $modelName = 'gemini-2.5-flash-lite';
                $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$modelName}:generateContent?key={$apiKey}";
                
                $resp = Http::withHeaders([
                    'Content-Type' => 'application/json',
                ])->post(
                    $endpoint,
                    ['contents' => [['role' => 'user', 'parts' => [['text' => $prompt]]]]]
                );

                if ($resp->status() === 404) {
                    Log::error("Gemini 404 Error Body: " . $resp->body());
                    Log::error("Gemini 404 URL yang ditembak: " . $endpoint);
                }

                Log::info("Gemini responded with status {$resp->status()}", $resp->json());

                if ($resp->failed()) {
                    Log::error("Gemini API failed ({$resp->status()}): " . $resp->body());
                }

                if ($resp->successful()) {
                    $aiText = $this->extractGeminiText($resp->json());
                    if (!empty($aiText)) {
                        $rst .= "\n**Deskripsi (AI Generated):**\n\n" . trim($aiText) . "\n";
                    }
                } else {
                    $rst .= "\n**Deskripsi (AI Generated):**\n\nGagal memuat deskripsi dari Gemini (Status: {$resp->status()}).\n";
                }
            } else {
                Log::warning("Gemini API Key is missing. Skipping AI generation for ID {$character->id}.");
            }
        } catch (\Throwable $e) {
            Log::error("Gemini error for ID {$character->id}: " . $e->getMessage());
        }

        Storage::put($rstPath, $rst);
        Storage::put($jsonPath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    private function extractGeminiText(array $resp): string
    {
        $rawText = '';

        if (!empty($resp['candidates'])) {
            foreach ($resp['candidates'] as $candidate) {
                if (!empty($candidate['content']['parts'])) {
                    foreach ($candidate['content']['parts'] as $part) {
                        if (!empty($part['text'])) {
                            $rawText = $part['text'];
                            break 2; 
                        }
                    }
                }
                if (empty($rawText) && !empty($candidate['output_text'])) $rawText = $candidate['output_text'];
                if (empty($rawText) && !empty($candidate['text'])) $rawText = $candidate['text'];
            }
        }
        
        if (empty($rawText) && !empty($resp['output']['text'])) $rawText = $resp['output']['text'];
        if (empty($rawText) && !empty($resp['output_text'])) $rawText = $resp['output_text'];
        if (empty($rawText) && !empty($resp['output'])) $rawText = $resp['output'];

        $cleanText = preg_replace('/^[\s\t]*```[a-zA-Z]*[\s\t]*$/m', '', $rawText);
        
        $cleanText = preg_replace('/^[\s\t]*```[\s\t]*$/m', '', $cleanText);

        return trim($cleanText);
    }
}