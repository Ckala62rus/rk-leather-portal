<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\PortalSettingServiceInterface;
use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\News;
use App\Models\Phonebook;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        private readonly PortalSettingServiceInterface $portalSettingService
    ) {}

    public function index(Request $request): Response
    {
        $stats = [
            'news' => News::count(),
            'users' => User::count(),
            'documents' => Document::count(),
            'phones' => Phonebook::count(),
        ];

        $latestNews = News::query()
            ->latest('created_at')
            ->take(5)
            ->get(['id', 'title', 'created_at', 'published_at', 'views_count', 'is_published']);

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'latestNews' => $latestNews,
            'background' => $this->portalSettingService->getBackgroundUrl(),
        ]);
    }
}
