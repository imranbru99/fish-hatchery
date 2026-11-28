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

        return back()->with('success', 'Thanks! Rillwater will follow up within one business day.');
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
            'trout-fingerlings' => [
                'title' => 'Trout Fingerlings',
                'summary' => 'Rainbow and cutthroat fingerlings with lot codes and density guidance.',
                'body' => 'Rillwater matches fingerling size to pond depth and forage so ranch lakes stock with realistic survival expectations — not wishful counts.',
                'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80',
            ],
            'salmon-fingerlings' => [
                'title' => 'Salmon Fingerlings',
                'summary' => 'Seasonal salmon lots for private waters and partner programs where permitted.',
                'body' => 'Salmon orders include species notes, haul density, and delivery windows so oxygen and temperature stay managed on the road.',
                'image' => 'https://images.unsplash.com/photo-1535591273668-578e31182c4f?auto=format&fit=crop&w=1600&q=80',
            ],
            'pond-stocking' => [
                'title' => 'Pond Stocking Delivery',
                'summary' => 'Oxygenated tank delivery with on-site release notes.',
                'body' => 'Stocking days document load counts, water temp, and release method so your invoice matches what entered the pond.',
                'image' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80',
            ],
            'broodstock-consult' => [
                'title' => 'Broodstock Consult',
                'summary' => 'On-site advice for private brood programs and egg-take timing.',
                'body' => 'Consults cover brood condition, genetics notes, and calendar planning for landowners building long-term fishery goals.',
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80',
            ],
            'water-quality-check' => [
                'title' => 'Water Quality Check',
                'summary' => 'Field checks for DO, temp, and basic chemistry before stocking.',
                'body' => 'We recommend stocking only when water numbers support the load — saving both fish and your season.',
                'image' => 'https://images.unsplash.com/photo-1439066615861-d1af74d74000?auto=format&fit=crop&w=1600&q=80',
            ],
            'custom-grow-out' => [
                'title' => 'Custom Grow-Out',
                'summary' => 'Contract grow-out to target size before delivery.',
                'body' => 'Grow-out contracts reserve raceway space with feed logs so larger fish arrive on the date you scheduled.',
                'image' => 'https://images.unsplash.com/photo-1464226184886-96c4f9d4b2f7?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
