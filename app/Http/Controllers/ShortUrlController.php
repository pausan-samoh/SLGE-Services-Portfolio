<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ShortUrlController extends Controller
{
    private function exec() { return Auth::guard('executive')->user(); }

    public function index()
    {
        $exec = $this->exec();
        $urls = $exec->isAdmin()
            ? ShortUrl::with('creator')->latest()->paginate(20)
            : ShortUrl::where('created_by_exec_id', $exec->id)->latest()->paginate(20);
        return view('aeris.shorturls.index', compact('urls', 'exec'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'target_url' => 'required|url|max:2048',
            'slug'       => 'nullable|alpha_dash|min:3|max:50|unique:aeris_short_urls,slug',
        ]);

        $slug = $request->slug ?: Str::random(7);

        ShortUrl::create([
            'slug'                => $slug,
            'target_url'          => $request->target_url,
            'created_by_exec_id'  => $this->exec()->id,
        ]);

        return back()->with('success', "Short URL created: /r/{$slug}");
    }

    /** Public redirect — no auth required */
    public function redirect(string $slug)
    {
        $url = ShortUrl::where('slug', $slug)->firstOrFail();
        $url->increment('click_count');
        return redirect($url->target_url);
    }

    public function destroy(ShortUrl $shortUrl)
    {
        $exec = $this->exec();
        abort_unless($exec->isAdmin() || $shortUrl->created_by_exec_id === $exec->id, 403);
        $shortUrl->delete();
        return back()->with('success', 'Short URL deleted.');
    }
}
