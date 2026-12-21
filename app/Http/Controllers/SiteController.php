<?php

namespace App\Http\Controllers;

use App\Enums\FaqGroup;
use App\Models\AppItem;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SiteController extends Controller
{
    public function home(): View
    {
        $apps = AppItem::query()->active()->ordered()->get();
        $orbitApps = $apps->where('show_in_orbit', true)->values();
        $latestPosts = Post::query()
            ->published()
            ->with('category')
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('site.home', [
            'apps' => $apps,
            'orbitApps' => $orbitApps,
            'latestPosts' => $latestPosts,
        ]);
    }

    public function apps(): View
    {
        $apps = AppItem::query()->active()->ordered()->get();

        return view('site.apps', [
            'apps' => $apps,
        ]);
    }

    public function klinikPackages(): View
    {
        $faqs = Faq::query()
            ->active()
            ->where('group', FaqGroup::Klinik->value)
            ->ordered()
            ->get();

        return view('site.klinik-paketleri', [
            'faqs' => $faqs,
        ]);
    }

    public function petshopPackages(): View
    {
        $faqs = Faq::query()
            ->active()
            ->where('group', FaqGroup::Petshop->value)
            ->ordered()
            ->get();

        return view('site.petshop-paketleri', [
            'faqs' => $faqs,
        ]);
    }

    public function blogIndex(Request $request): View
    {
        $categorySlug = trim((string) $request->query('kategori', ''));
        $categories = PostCategory::query()->orderBy('sort_order')->orderBy('name')->get();

        $query = Post::query()
            ->published()
            ->with(['category', 'author'])
            ->latest('published_at');

        $activeCategory = null;
        if ($categorySlug !== '') {
            $activeCategory = $categories->firstWhere('slug', $categorySlug);
            if ($activeCategory) {
                $query->where('post_category_id', $activeCategory->id);
            }
        }

        $posts = $query->paginate(9)->withQueryString();

        return view('site.blog.index', [
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
        ]);
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()
            ->published()
            ->with(['category', 'author'])
            ->where('slug', $slug)
            ->firstOrFail();

        $post->increment('views_count');

        $relatedPosts = Post::query()
            ->published()
            ->where('id', '!=', $post->id)
            ->when($post->post_category_id, fn ($q) => $q->where('post_category_id', $post->post_category_id))
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('site.blog.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    public function page(string $slug): View
    {
        $page = Page::query()
            ->published()
            ->with('appItem')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('site.page', [
            'page' => $page,
        ]);
    }

    public function sitemap(): Response
    {
        $staticUrls = [
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => url('/uygulamalar'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => url('/klinik-paketleri'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => url('/petshop-paketleri'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => url('/blog'), 'priority' => '0.8', 'changefreq' => 'weekly'],
        ];

        $pages = Page::query()->published()->ordered()->get();
        $posts = Post::query()->published()->latest('published_at')->get();

        $xml = view('site.sitemap', [
            'staticUrls' => $staticUrls,
            'pages' => $pages,
            'posts' => $posts,
        ])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $default = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /install\n\nSitemap: ".url('/sitemap.xml')."\n";
        $content = (string) SiteSetting::getValue('robots_txt', $default);

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function appAds(): Response
    {
        $staticPath = public_path('app-ads.txt');
        $content = File::exists($staticPath)
            ? File::get($staticPath)
            : (string) SiteSetting::getValue('app_ads_txt', 'google.com, pub-2171908341466488, DIRECT, f08c47fec0942fa0');

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function publicStorage(string $path): BinaryFileResponse
    {
        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');

        if (
            $cleanPath === ''
            || str_contains($cleanPath, '..')
            || str_contains($cleanPath, "\0")
            || str_starts_with($cleanPath, '.')
            || str_contains($cleanPath, '/.')
        ) {
            abort(404);
        }

        $publicRoot = realpath(storage_path('app/public'));
        if ($publicRoot === false) {
            abort(404);
        }

        $fullPath = realpath($publicRoot.DIRECTORY_SEPARATOR.$cleanPath);
        if (
            $fullPath === false
            || ! str_starts_with($fullPath, $publicRoot.DIRECTORY_SEPARATOR)
            || ! is_file($fullPath)
        ) {
            abort(404);
        }

        return response()->file($fullPath, [
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }
}
