<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class IngestionController extends Controller
{
    private $ingestionUrl;
    public function __construct() {
        $this->ingestionUrl = config('services.ai_service.ingestion_url', 'http://localhost:8004');
    }

    public function upload(Request $request) {
        $request->validate(['file' => 'required|file']);
        $file = $request->file('file');
        $temp = $file->store('temp');
        $path = Storage::path($temp);
        $response = Http::attach('file', file_get_contents($path), $file->getClientOriginalName())
            ->post($this->ingestionUrl . '/ingest', ['metadata' => json_encode($request->input('metadata', []))]);
        Storage::delete($temp);
        return response()->json($response->json(), $response->status());
    }

    public function crawl(Request $request) {
        $request->validate(['url' => 'required|url']);
        $html = file_get_contents($request->url);
        $text = strip_tags($html);
        $response = Http::post($this->ingestionUrl . '/ingest-crawled', [
            'url' => $request->url,
            'content' => $text,
            'metadata' => $request->input('metadata', [])
        ]);
        return response()->json($response->json());
    }
}
