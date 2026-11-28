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

        return back()->with('success', 'Thanks! Northlane will follow up within one business day.');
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
            'contingent-search' => [
                'title' => 'Contingent Search',
                'summary' => 'Role-by-role sourcing with weekly pipeline updates.',
                'body' => 'Northlane runs contingent searches with scorecards, screening notes, and stage counts on the engagement.',
                'image' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=1600&q=80',
            ],
            'retained-search' => [
                'title' => 'Retained Search',
                'summary' => 'Exclusive searches with dedicated research and milestone billing.',
                'body' => 'Retained work includes research memos and structured debriefs after every loop.',
                'image' => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1600&q=80',
            ],
            'rpo-pod' => [
                'title' => 'RPO Pod',
                'summary' => 'Embedded recruiting capacity for burst hiring seasons.',
                'body' => 'RPO pods share your ATS rhythm while Northlane owns sourcing SLAs.',
                'image' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1600&q=80',
            ],
            'executive-search' => [
                'title' => 'Executive Search',
                'summary' => 'Leadership searches with confidential outreach and board-ready packs.',
                'body' => 'Executive scopes include stakeholder alignment and reference frameworks.',
                'image' => 'https://images.unsplash.com/photo-1573497019940-1cfe4d6ab2d0?auto=format&fit=crop&w=1600&q=80',
            ],
            'interview-coaching' => [
                'title' => 'Interview Coaching',
                'summary' => 'Candidate and panel coaching so loops stay consistent.',
                'body' => 'Coaching seats prepare panels with rubrics before the first live interview.',
                'image' => 'https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80',
            ],
            'offer-support' => [
                'title' => 'Offer Support',
                'summary' => 'Comp modeling and close plans tied to the search record.',
                'body' => 'Offer support logs counters and close notes so finance and hiring stay aligned.',
                'image' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
