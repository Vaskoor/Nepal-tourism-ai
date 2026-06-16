<?php
use Illuminate\Support\Facades\Route;
Route::get('/test', function () {
    return response()->json(['status' => 'ok']);
});
Route::post('/chat', function (\Illuminate\Http\Request $request) {
    $message = $request->input('message');
    try {
        $response = \Illuminate\Support\Facades\Http::timeout(30)->post('http://localhost:8001/chat', ['message' => $message]);
        return response()->json($response->json());
    } catch (\Exception $e) {
        return response()->json(['error' => 'Chat service unavailable'], 500);
    }
});
