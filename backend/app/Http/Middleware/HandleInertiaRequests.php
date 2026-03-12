<?php

namespace App\Http\Middleware;

use App\Contracts\PortalSettingServiceInterface;
use App\Contracts\UsefulLinkServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /** TTL кеша shared-данных (секунды). Сбрасывается при обновлении в админке. */
    private const SHARED_CACHE_TTL = 3600;

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     * Лого, фон и полезные ссылки кешируются — запросы к БД/медиа на каждый переход дают задержку 3–4 сек.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'roles' => $request->user()->roles->map(fn ($r) => ['slug' => $r->slug])->values()->all(),
                ] : null,
            ],
            'flash' => [
                'message' => fn () => $request->session()->get('message'),
                'error' => fn () => $request->session()->get('error'),
                'success' => fn () => $request->session()->get('success'),
            ],
            'portal' => $this->cachedPortal(),
            'navigation' => [
                'useful_links' => $this->cachedUsefulLinks(),
            ],
            'lfmEnabled' => (bool) env('LFM_ENABLED', false),
        ];
    }

    private function cachedPortal(): array
    {
        return Cache::remember('inertia_shared_portal', self::SHARED_CACHE_TTL, function () {
            $svc = app(PortalSettingServiceInterface::class);
            return [
                'logo' => $svc->getLogoUrl(),
                'background' => $svc->getBackgroundUrl(),
            ];
        });
    }

    private function cachedUsefulLinks(): array
    {
        return Cache::remember('inertia_shared_useful_links', self::SHARED_CACHE_TTL, function () {
            if (!Schema::hasTable('useful_links')) {
                return [];
            }
            return app(UsefulLinkServiceInterface::class)
                ->getActive()
                ->map->only(['id', 'title', 'url'])
                ->values()
                ->all();
        });
    }
}
