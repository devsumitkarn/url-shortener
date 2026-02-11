<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;
use Illuminate\Support\Str;

class UrlController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function shorten(Request $request)
    {
        $request->validate([
            'url' => 'required|url'
        ]);

        do {
            $shortCode = Str::random(6);
        } while (ShortUrl::where('short_code', $shortCode)->exists());

        $short = ShortUrl::create([
            'original_url' => $request->url,
            'short_code' => $shortCode
        ]);

        $shortUrl = url('/' . $shortCode);

        return back()->with('short_url', $shortUrl);
    }

    public function redirect($code)
    {
        $url = ShortUrl::where('short_code', $code)->first();

        if (!$url) {
            abort(404);
        }

        return redirect($url->original_url);
    }
}
