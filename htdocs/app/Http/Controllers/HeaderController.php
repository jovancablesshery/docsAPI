<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Traits\SphinxDocGenerator;
use App\Models\Character;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class HeaderController extends Controller
{
    use SphinxDocGenerator;

    public function detail(Request $request)
    {
        $name = urldecode($request->query('name'));
        $character = Character::where('name', $name)->firstOrFail();

        $jsonPath = "private/api/{$character->id}/{$character->id}.json";
        if (!empty($character->request_data)) {
            $requestData = json_decode($character->request_data, true);
        } elseif (Storage::exists($jsonPath)) {
            $requestData = json_decode(Storage::get($jsonPath), true);
        } else {
            $requestData = null;
        }

        $default_method = $requestData['method'] ?? 'GET';
        $default_url = $requestData['url']['raw'] ?? 'https://api.example.com';
        
        $default_body_json = '';
        if (isset($requestData['body'])) {
            $default_body_json = json_encode($requestData['body'], JSON_PRETTY_PRINT);
        }

        $method_to_run = strtoupper($request->input('method', $default_method));
        $url_to_run = $request->input('url', $default_url);
        $body_to_run = $request->input('body', $default_body_json);

        $autoHeaders = [
            (object)[
                'key' => 'Content-Type',
                'value' => 'application/json',
                'description' => 'Default JSON header',
            ],
        ];
        $headers = ['Content-Type: application/json', 'Accept: application/json'];

        $ch = curl_init($url_to_run);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method_to_run);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

        if (in_array($method_to_run, ['POST', 'PUT', 'PATCH', 'DELETE']) && !empty($body_to_run)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body_to_run);
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        $result = $curlError
            ? ['status' => 500, 'error' => 'Gagal mengirim request: ' . $curlError]
            : ['status' => $httpCode, 'response' => json_decode($response, true) ?: $response];

        return view('file.detail', [
            'character' => $character,
            'requestData' => $requestData,
            'autoHeaders' => $autoHeaders,
            'result' => $result,
            
            'url' => $default_url,
            'method' => $default_method,
            'body' => $default_body_json
        ]);
    }

    public function saveAsJson(Request $request)
    {
         $req = $request ?? request();

        try {
            $validated = $req->validate([
                'character_id' => 'required|integer|exists:characters,id',
                'json_data' => 'required|json', 
            ]);

            $character = Character::find($validated['character_id']);
            
            $jsonContent = json_decode($validated['json_data'], true); 
            $jsonStringToSave = json_encode($jsonContent, JSON_PRETTY_PRINT);

            $folderPath = "private/api/{$character->id}/";
            $jsonPath = "{$folderPath}{$character->id}.json";

            if (!Storage::exists($folderPath)) {
                Storage::makeDirectory($folderPath);
            }

            Storage::put($jsonPath, $jsonStringToSave);
            $character->request_data = $jsonStringToSave;
            $character->save();

            $this->generateSphinxFileForCharacter($character, true); 

            return response()->json([
                'status' => 'success',
                'message' => "File {$character->id}.json berhasil disimpan dan dokumen RST diperbarui!",
            ]);
        } 
        catch (ValidationException $e) {
            $errorMessage = implode('; ', $e->validator->errors()->all()); 
            Log::error('Gagal menyimpan JSON (Validation): ' . $errorMessage);
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal: ' . $errorMessage,
            ], 422);
        }
        catch (\Throwable $e) { 
            $message = "Gagal menyimpan file JSON: " . $e->getMessage();
            
            Log::error('Gagal menyimpan JSON: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $message,
            ], 500);
        }
    }
    public function saveApiResponse(Request $request)
    {
        $validated = $request->validate([
            'character_id' => 'required|integer',
            'json_data' => 'required|json',
        ]);

        $character = Character::find($validated['character_id']);
        if (!$character) {
            return response()->json(['status' => 'error', 'message' => 'Character not found'], 404);
        }

        $folderPath = "private/api/{$character->id}/";
        $jsonPath = "{$folderPath}{$character->id}.json";

        if (!Storage::exists($folderPath)) {
            Storage::makeDirectory($folderPath);
        }

        Storage::put($jsonPath, $validated['json_data']);
        $character->request_data = $validated['json_data'];
        $character->save();

        return response()->json(['status' => 'success', 'message' => 'Request data saved!']);
    }

    public function update(Request $request)
    {
        try {
            $validated = $request->validate([
                'character_id' => 'required|integer|exists:characters,id',
            ]);

            $character = Character::find($validated['character_id']);
            $character->request_data = json_encode($request->all(), JSON_PRETTY_PRINT);
            $character->save();

            return response()->json(['message' => 'Data updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
