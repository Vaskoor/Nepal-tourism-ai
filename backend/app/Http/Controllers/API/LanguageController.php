<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switch(Request $request)
    {
        $request->validate(['locale' => 'required|in:en,ne,hi,zh,de,fr,ja,es,ru,ar']);
        Session::put('locale', $request->locale);
        App::setLocale($request->locale);
        return response()->json(['success' => true, 'locale' => $request->locale]);
    }
}
