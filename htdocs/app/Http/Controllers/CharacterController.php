<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Traits\SphinxDocGenerator;
use App\Models\Character;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Exception;

class CharacterController extends Controller
{
    use SphinxDocGenerator;

    public function index()
    {
        $characters = Character::orderBy('name', 'asc')->get();
        return view('character.index', compact('characters'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
        'name' => 'required|string|max:225|unique:characters,name', 
        ]);

        $character = new Character();
        $character->name = $validated['name'];

        $character->save();

        return redirect()->route('file.detail', ['name' => $character->name]);
    }

    public function destroy(Character $character)
    {
        $folderPath = "private/api/{$character->id}/";

        if (Storage::exists($folderPath)) {
            Storage::deleteDirectory($folderPath);
        }

        $character->delete();

        return redirect()->route('dashboard')->with('success', 'API berhasil dihapus!');
    }


    public function importJson()
    {
        $req = request();

        $req->validate([
            'json_file' => 'required|file|mimetypes:application/json,application/octet-stream',
        ]);

        try {
            $file = $req->file('json_file');
            $content = file_get_contents($file->getRealPath());
            $data = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('File JSON tidak valid atau formatnya rusak.');
            }

            if (!isset($data['item']) || !is_array($data['item'])) {
                throw new Exception('File JSON ini tidak memiliki format Postman (key "item" tidak ditemukan).');
            }

            $apiRequests = $data['item'];
            $importCount = 0;

            foreach ($apiRequests as $requestItem) {
                
                if (isset($requestItem['name']) && isset($requestItem['request'])) {
                    
                    Character::create([
                        'name' => $requestItem['name'],
                        'request_data' => json_encode($requestItem['request']),
                    ]);
                    
                    $importCount++;
                }
            }

            if ($importCount == 0) {
                 return back()->with('error', 'File JSON valid, tapi tidak ada item di dalamnya yang bisa diimpor.');
            }

            return back()->with('success', "Berhasil mengimpor " . $importCount . " item API dari file Postman!");

        } catch (Exception $e) {
            Log::error('Error saat impor JSON: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
