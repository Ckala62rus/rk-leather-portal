<?php

namespace App\Http\Controllers\Inertia;

use App\Http\Controllers\Controller;
use App\Contracts\NewsCategoryServiceInterface;
use App\Contracts\NewsServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Контроллер для страниц новостей через Inertia
 */
class NewsController extends Controller
{
    public function __construct(
        private readonly NewsServiceInterface $newsService,
        private readonly NewsCategoryServiceInterface $categoryService
    ) {}

    /**
     * Отобразить страницу со списком новостей
     * 
     * @param Request $request
     * @return Response
     */
    public function index(Request $request): Response
    {
        $limit = $request->get('limit', 10);
        $categoryId = $request->get('category_id');
        
        $news = $this->newsService->getAllNews($limit, $categoryId, true);
        $hasMedia = Schema::hasTable('media');
        $categories = collect($this->categoryService->getAllCategoriesWithCount());
        $selectedCategoryId = $categoryId ? (int) $categoryId : null;
        $selectedCategory = $selectedCategoryId
            ? $categories->firstWhere('id', $selectedCategoryId)
            : null;
        
        return Inertia::render('News/Index', [
            'news' => collect($news->items())->map(function ($item) use ($hasMedia) {
                $imageUrl = '';
                if ($hasMedia) {
                    $imageUrl = $item->getFirstMediaUrl('preview') ?: $item->getFirstMediaUrl('images');
                }

                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'content' => $item->content,
                    'preview_text' => $item->preview_text,
                    'created_at' => $item->created_at,
                    'published_at' => $item->published_at,
                    'views_count' => $item->views_count,
                    'is_important' => $item->is_important ?? false,
                    'image' => $imageUrl !== '' ? $imageUrl : '/images/news-placeholder.svg',
                    'category' => $item->category ? [
                        'id' => $item->category->id,
                        'name' => $item->category->name,
                    ] : null,
                ];
            })->values()->all(),
            'categories' => $categories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'news_count' => $category->news_count,
                ];
            })->values()->all(),
            'selectedCategory' => $selectedCategory ? [
                'id' => $selectedCategory->id,
                'name' => $selectedCategory->name,
            ] : null,
            'pagination' => [
                'current_page' => $news->currentPage(),
                'last_page' => $news->lastPage(),
                'per_page' => $news->perPage(),
                'total' => $news->total(),
            ],
        ]);
    }

    /**
     * Отобразить страницу детального просмотра новости
     * 
     * @param int $id ID новости
     * @param Request $request
     * @return Response
     */
    public function show(int $id, Request $request): Response
    {
        $news = $this->newsService->getNewsById($id);
        
        if (!$news || !$news->is_published || ($news->published_at && $news->published_at->isFuture())) {
            abort(404);
        }
        
        // Увеличиваем счетчик просмотров
        $this->newsService->incrementViews($id, $request->ip());
        
        $isNew = $this->newsService->isNew($id);
        
        $news->load(['category', 'author']);

        $attachments = [];
        $videos = [];
        $images = [];
        if (Schema::hasTable('media')) {
            $videos = $news->getMedia('videos')
                ->map(fn ($media) => [
                    'id' => $media->id,
                    'url' => $media->getUrl(),
                    'name' => $media->name,
                    'mime_type' => $media->mime_type ?? 'video/mp4',
                ])
                ->values()->all();
            $allAttachments = $news->getMedia('attachments');
            $videoFromAttachments = $allAttachments
                ->filter(fn ($m) => str_starts_with($m->mime_type ?? '', 'video/'));
            if ($videoFromAttachments->isNotEmpty() && empty($videos)) {
                foreach ($videoFromAttachments as $m) {
                    $videos[] = [
                        'id' => $m->id,
                        'url' => $m->getUrl(),
                        'name' => $m->name,
                        'mime_type' => $m->mime_type ?? 'video/mp4',
                    ];
                }
            }
            $attachments = $allAttachments
                ->reject(fn ($m) => str_starts_with($m->mime_type ?? '', 'video/'))
                ->map(fn ($media) => [
                    'id' => $media->id,
                    'url' => $media->getUrl(),
                    'name' => $media->name,
                    'mime_type' => $media->mime_type,
                    'size' => $media->size,
                ])
                ->values()->all();

            $images = $news->getMedia('images')->map(function ($media) {
                return [
                    'id' => $media->id,
                    'url' => $media->getUrl(),
                    'name' => $media->name,
                ];
            })->values()->all();
        }

        return Inertia::render('News/Show', [
            'news' => [
                'id' => $news->id,
                'title' => $news->title,
                'content' => $news->content,
                'preview_text' => $news->preview_text,
                'created_at' => $news->created_at,
                'published_at' => $news->published_at,
                'views_count' => $news->views_count,
                'is_important' => $news->is_important ?? false,
                'category' => $news->category ? [
                    'id' => $news->category->id,
                    'name' => $news->category->name,
                ] : null,
                'author' => $news->author ? [
                    'id' => $news->author->id,
                    'name' => $news->author->name,
                ] : null,
                'images' => $images,
                'videos' => $videos,
                'attachments' => $attachments,
            ],
            'isNew' => $isNew,
        ]);
    }
}
