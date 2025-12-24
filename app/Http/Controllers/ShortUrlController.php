<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShortUrlRequest;
use App\Models\ShortUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ShortUrlController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        abort_unless(Gate::forUser($user)->allows('short-urls.viewAny'), 403);

        $query = ShortUrl::query()
            ->with(['createdBy', 'company'])
            ->latest();

        $search = (string) $request->query('q', '');
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('original_url', 'like', "%{$search}%");
            });
        }

        if ($user->isAdmin()) {
            $query->where('company_id', '!=', $user->company_id);
        }

        if ($user->isMember()) {
            $query->where('created_by_user_id', '!=', $user->id);
        }

        $shortUrls = $query->paginate(20)->withQueryString();

        return view('short_urls.index', [
            'shortUrls' => $shortUrls,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless(Gate::forUser($request->user())->allows('short-urls.create'), 403);

        return view('short_urls.create');
    }

    public function store(StoreShortUrlRequest $request): RedirectResponse
    {
        $code = Str::lower(Str::random(7));

        while (ShortUrl::query()->where('code', $code)->exists()) {
            $code = Str::lower(Str::random(7));
        }

        ShortUrl::create([
            'company_id' => $request->user()->company_id,
            'created_by_user_id' => $request->user()->id,
            'code' => $code,
            'original_url' => $request->validated()['original_url'],
            'active' => true,
        ]);

        return redirect()->route('short-urls.index')->with('status', 'Short URL created.');
    }

    public function resolve(Request $request, string $code): RedirectResponse
    {
        $shortUrl = ShortUrl::query()->where('code', $code)->firstOrFail();

        abort_if(! $shortUrl->active, 404);

        return redirect()->away($shortUrl->original_url);
    }
}
