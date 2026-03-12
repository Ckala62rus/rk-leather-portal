<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\NewsDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\News\StoreNewsRequest;
use App\Http\Requests\News\UpdateNewsRequest;
use App\Contracts\NewsCategoryServiceInterface;
use App\Contracts\NewsServiceInterface;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class NewsPageController extends Controller
{
    public function __construct(
        private readonly NewsServiceInterface $newsService,
        private readonly NewsCategoryServiceInterface $categoryService
    ) {}

    public function index(Request $request): Response
    {
        $news = $this->newsService->getAllNews(20);

        return Inertia::render('Admin/News/Index', [
            'news' => collect($news->items())->map(function ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'is_published' => $item->is_published,
                    'created_at' => $item->created_at,
                    'published_at' => $item->published_at,
                    'views_count' => $item->views_count,
                ];
            })->values()->all(),
        ]);
    }

    public function create(): Response
    {
        $categories = $this->categoryService->getAllCategoriesWithCount();

        return Inertia::render('Admin/News/Create', [
            'categories' => collect($categories)->map(function ($category) {
                return [
                    'id' => data_get($category, 'id'),
                    'name' => data_get($category, 'name'),
                ];
            })->values()->all(),
        ]);
    }

    public function edit(News $news): Response
    {
        $news->load(['category']);
        $images = Schema::hasTable('media') ? $news->getMedia('images')->map(function ($media) {
            return [
                'id' => $media->id,
                'url' => $media->getUrl(),
                'name' => $media->name,
            ];
        })->values()->all() : [];

        $allAttachments = Schema::hasTable('media') ? $news->getMedia('attachments') : collect();
        $videoMedia = $allAttachments->filter(fn ($m) => str_starts_with($m->mime_type ?? '', 'video/'));
        if ($videoMedia->isNotEmpty()) {
            foreach ($videoMedia as $m) {
                $m->move($news, 'videos');
            }
            $allAttachments = $news->getMedia('attachments');
        }
        $videos = Schema::hasTable('media') ? $news->getMedia('videos')->map(function ($media) {
            return [
                'id' => $media->id,
                'url' => $media->getUrl(),
                'name' => $media->name,
                'mime_type' => $media->mime_type ?? 'video/mp4',
            ];
        })->values()->all() : [];

        $attachments = $allAttachments->map(function ($media) {
            return [
                'id' => $media->id,
                'url' => $media->getUrl(),
                'name' => $media->name,
            ];
        })->values()->all();

        $preview = Schema::hasTable('media') ? $news->getFirstMediaUrl('preview') : null;
        $categories = $this->categoryService->getAllCategoriesWithCount();

        $content = $this->normalizeContentStorageUrls($news->content ?? '');

        return Inertia::render('Admin/News/Edit', [
            'categories' => collect($categories)->map(function ($category) {
                return [
                    'id' => data_get($category, 'id'),
                    'name' => data_get($category, 'name'),
                ];
            })->values()->all(),
            'news' => [
                'id' => $news->id,
                'title' => $news->title,
                'content' => $content,
                'preview_text' => $news->preview_text,
                'category_id' => $news->category_id,
                'tags' => $news->tags,
                'slug' => $news->slug,
                'is_published' => $news->is_published,
                'published_at' => $news->published_at?->format('Y-m-d H:i:s'),
                'is_important' => $news->is_important,
                'is_pinned' => $news->is_pinned,
                'allow_comments' => $news->allow_comments,
                'preview' => $preview,
                'images' => $images,
                'videos' => $videos,
                'attachments' => $attachments,
            ],
        ]);
    }

    public function store(StoreNewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['author_id'] = $request->user()->id;
        $baseSlug = $data['slug'] ?? Str::slug($data['title']);
        if ($baseSlug) {
            $slug = $baseSlug;
            $counter = 2;
            while (News::query()->where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            $data['slug'] = $slug;
        }
        if (!empty($data['is_published']) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $news = $this->newsService->createNews(NewsDTO::fromArray($data));

        if ($request->hasFile('preview')) {
            $news->addMedia($request->file('preview'))->toMediaCollection('preview');
        }

        foreach ($request->file('images', []) as $image) {
            $news->addMedia($image)->toMediaCollection('images');
        }

        foreach ($request->file('attachments', []) as $attachment) {
            $mime = $attachment->getMimeType();
            if (str_starts_with($mime ?? '', 'video/')) {
                $news->addMedia($attachment)->toMediaCollection('videos');
            } else {
                $news->addMedia($attachment)->toMediaCollection('attachments');
            }
        }

        foreach ($request->file('videos', []) as $video) {
            $news->addMedia($video)->toMediaCollection('videos');
        }

        return redirect()->route('admin.news.index')->with('success', 'Новость создана');
    }

    public function update(UpdateNewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();
        $data['author_id'] = $request->user()->id;
        $baseSlug = $data['slug'] ?? Str::slug($data['title']);
        if ($baseSlug) {
            $slug = $baseSlug;
            $counter = 2;
            while (News::query()->where('slug', $slug)->where('id', '!=', $news->id)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            $data['slug'] = $slug;
        }
        if (!empty($data['is_published']) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        if (empty($data['is_published'])) {
            $data['published_at'] = null;
        }

        $this->newsService->updateNews($news->id, NewsDTO::fromArray($data));

        if ($request->boolean('remove_preview') && !$request->hasFile('preview')) {
            $news->clearMediaCollection('preview');
        }

        if ($request->has('existing_images')) {
            $existingImages = $request->input('existing_images', []);
            if (is_string($existingImages)) {
                $existingImages = json_decode($existingImages, true) ?? [];
            }
            $keepImages = collect($existingImages)
                ->map(fn($id) => (int) $id)
                ->filter()
                ->values()
                ->all();
            $news->getMedia('images')->each(function ($media) use ($keepImages) {
                if (!in_array($media->id, $keepImages, true)) {
                    $media->delete();
                }
            });
        }

        if ($request->has('existing_attachments')) {
            $existingAttachments = $request->input('existing_attachments', []);
            if (is_string($existingAttachments)) {
                $existingAttachments = json_decode($existingAttachments, true) ?? [];
            }
            $keepAttachments = collect($existingAttachments)
                ->map(fn($id) => (int) $id)
                ->filter()
                ->values()
                ->all();
            $news->getMedia('attachments')->each(function ($media) use ($keepAttachments) {
                if (!in_array($media->id, $keepAttachments, true)) {
                    $media->delete();
                }
            });
        }

        if ($request->hasFile('preview')) {
            $news->clearMediaCollection('preview');
            $news->addMedia($request->file('preview'))->toMediaCollection('preview');
        }

        foreach ($request->file('images', []) as $image) {
            $news->addMedia($image)->toMediaCollection('images');
        }

        foreach ($request->file('attachments', []) as $attachment) {
            $mime = $attachment->getMimeType();
            if (str_starts_with($mime ?? '', 'video/')) {
                $news->addMedia($attachment)->toMediaCollection('videos');
            } else {
                $news->addMedia($attachment)->toMediaCollection('attachments');
            }
        }

        $existingVideos = $request->input('existing_videos', []);
        $videoOrder = $request->input('video_order', []);
        if (is_string($existingVideos)) {
            $existingVideos = json_decode($existingVideos, true) ?? [];
        }
        if (is_string($videoOrder)) {
            $videoOrder = json_decode($videoOrder, true) ?? [];
        }
        $keepVideoIds = array_map('intval', array_filter($existingVideos));
        $news->getMedia('videos')->each(function ($media) use ($keepVideoIds) {
            if (!in_array($media->id, $keepVideoIds, true)) {
                $media->delete();
            }
        });
        $newMediaIds = [];
        foreach ($request->file('videos', []) as $video) {
            $m = $news->addMedia($video)->toMediaCollection('videos');
            $newMediaIds[] = $m->id;
        }
        $orderedIds = array_merge(
            array_map('intval', array_filter($videoOrder)),
            $newMediaIds
        );
        if (!empty($orderedIds)) {
            \Spatie\MediaLibrary\MediaCollections\Models\Media::setNewOrder($orderedIds);
        }

        return redirect()->route('admin.news.index')->with('success', 'Новость обновлена');
    }

    public function destroy(News $news): RedirectResponse
    {
        $news->clearMediaCollection('preview');
        $news->clearMediaCollection('images');
        $news->clearMediaCollection('videos');
        $news->clearMediaCollection('attachments');
        $this->newsService->deleteNews($news->id);

        return redirect()->route('admin.news.index')->with('success', 'Новость удалена');
    }

    /**
     * Нормализует относительные пути storage в img src к абсолютным (/storage/...).
     * Иначе картинки не отображаются в редакторе на /admin/news/{id}/edit.
     */
    private function normalizeContentStorageUrls(string $html): string
    {
        if ($html === '') {
            return $html;
        }

        $base = rtrim(config('app.url', ''), '/');

        return preg_replace_callback(
            '#\bsrc=["\']((?:\.\./)*(?:\./)*)(storage/[^"\']+)["\']#i',
            static function (array $m) use ($base) {
                $path = '/' . ltrim($m[2], '/');
                $url = $base ? $base . $path : $path;

                return 'src="' . $url . '"';
            },
            $html
        );
    }
}
