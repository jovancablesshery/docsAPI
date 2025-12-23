<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Traits\SphinxDocGenerator;
use App\Models\Character;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log; 

class ApiTesterController extends Controller
{
    use SphinxDocGenerator; 

    public function send(Request $request)
    {
        $validated = $request->validate([
            'character_id' => 'required|integer|exists:characters,id', 
            'url' => 'required|string',
            'method' => 'required|string',
            'headers' => 'nullable|array',
            'body' => 'nullable',
            'request_data_full' => 'required|array', 
        ]);

        $character = Character::find($validated['character_id']);

        if (!$character) {
             return response()->json(['status' => 'error', 'message' => 'Character not found.'], 404);
        }

        try {
            $character->request_data = json_encode($validated['request_data_full']); 
            // $character->url = $validated['url'];
            // $character->method = strtoupper($validated['method']);
            $character->save(); 

            $this->generateSphinxFileForCharacter($character, true); 
            
            Log::info("Sphinx and Gemini generation complete for Character ID {$character->id} after SEND.");

        } catch (\Throwable $e) {
            Log::warning("Sphinx/Gemini generation failed: " . $e->getMessage());
        }

        try {
            $method = strtolower($validated['method']);
            $url = $validated['url'];
            $headers = $validated['headers'] ?? [];
            $options = [];

            if (!empty($validated['body'])) {
                 if (is_array($validated['body'])) {
                     $options['json'] = $validated['body'];
                 } else {
                     $decoded = json_decode($validated['body'], true);
                     $options['body'] = $decoded ?? $validated['body']; 
                 }
            }

            $response = Http::withHeaders($headers)->send($method, $url, $options);

            $body = json_decode($response->body(), true) ?? $response->body();

            return response()->json([
                'status' => 'success',
                'code' => $response->status(),
                'body' => $body,
                'headers' => $response->headers(),
            ], $response->status());

        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
