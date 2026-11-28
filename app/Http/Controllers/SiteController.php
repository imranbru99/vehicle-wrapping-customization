<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Vinylridge will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'fleet-wrap' => [
                'title' => 'Fleet Wrap',
                'summary' => 'Multi-vehicle commercial wraps with shared brand templates.',
                'body' => 'Vinylridge templates doors and rears so fleets look consistent across vans and trucks.',
                'image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'color-change-vinyl' => [
                'title' => 'Color-Change Vinyl',
                'summary' => 'Full-body color change without a paint booth.',
                'body' => 'Color-change installs include edge seals and aftercare guidance for coastal sun.',
                'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80',
            ],
            'partial-wrap' => [
                'title' => 'Partial Wrap',
                'summary' => 'Hoods, roofs, and accent panels for brand pop on a budget.',
                'body' => 'Partials target high-visibility panels when full wraps are not required.',
                'image' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1600&q=80',
            ],
            'commercial-lettering' => [
                'title' => 'Commercial Lettering',
                'summary' => 'DOT-aware lettering and phone numbers for service fleets.',
                'body' => 'We size lettering for readability at curb distance, not just the mockup screen.',
                'image' => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1600&q=80',
            ],
            'ppf-accents' => [
                'title' => 'PPF Accents',
                'summary' => 'Paint-protection film on high-impact edges and bumpers.',
                'body' => 'PPF accents protect painted edges around wrap transitions.',
                'image' => 'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?auto=format&fit=crop&w=1600&q=80',
            ],
            'wrap-removal' => [
                'title' => 'Wrap Removal',
                'summary' => 'Clean removal with adhesive cleanup before resale or rewrap.',
                'body' => 'Removal includes adhesive wipe-down so paint is ready for the next finish.',
                'image' => 'https://images.unsplash.com/photo-1506521781263-d8422e82f08e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
