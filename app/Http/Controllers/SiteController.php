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

        return back()->with('success', 'Thanks! Meridian will follow up within one business day.');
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
            'selective-admissions' => [
                'title' => 'Selective Admissions Tour',
                'summary' => 'Selective Admissions Tour with ERP-tracked intake.',
                'body' => 'Meridian selective admissions tour desks log pupil notes, guardian contacts, and billing codes on one enrollment record.',
                'image' => 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-k5-enrollment' => [
                'title' => 'Private K-5 Enrollment',
                'summary' => 'Private K-5 Enrollment with ERP-tracked intake.',
                'body' => 'Meridian private k-5 enrollment desks log pupil notes, guardian contacts, and billing codes on one enrollment record.',
                'image' => 'https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80',
            ],
            'classical-literacy' => [
                'title' => 'Classical Literacy Track',
                'summary' => 'Classical Literacy Track with ERP-tracked intake.',
                'body' => 'Meridian classical literacy track desks log pupil notes, guardian contacts, and billing codes on one enrollment record.',
                'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'progress-conference' => [
                'title' => 'Parent Progress Conference',
                'summary' => 'Parent Progress Conference with ERP-tracked intake.',
                'body' => 'Meridian parent progress conference desks log pupil notes, guardian contacts, and billing codes on one enrollment record.',
                'image' => 'https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80',
            ],
            'extended-day' => [
                'title' => 'Extended Day Program',
                'summary' => 'Extended Day Program with ERP-tracked intake.',
                'body' => 'Meridian extended day program desks log pupil notes, guardian contacts, and billing codes on one enrollment record.',
                'image' => 'https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80',
            ],
            'enrichment-friday' => [
                'title' => 'Friday Enrichment Electives',
                'summary' => 'Friday Enrichment Electives with ERP-tracked intake.',
                'body' => 'Meridian friday enrichment electives desks log pupil notes, guardian contacts, and billing codes on one enrollment record.',
                'image' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
