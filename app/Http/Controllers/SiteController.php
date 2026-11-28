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

        return back()->with('success', 'Thanks! Ambercomb will follow up within one business day.');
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
            'mead-flight' => [
                'title' => 'Mead Flight',
                'summary' => 'Traditional, melomel, and session pours with host notes.',
                'body' => 'Ambercomb logs open bottles against the pour sheet for each flight.',
                'image' => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?auto=format&fit=crop&w=1600&q=80',
            ],
            'hive-education-talk' => [
                'title' => 'Hive Education Talk',
                'summary' => 'Honey lot stories and fermentation basics for visitors.',
                'body' => 'Hive talks schedule educator time and sample pours on one job.',
                'image' => 'https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-tasting' => [
                'title' => 'Private Tasting',
                'summary' => 'Hosted private pours for small groups.',
                'body' => 'Private tastings lock room time, bottle list, and deposits.',
                'image' => 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-case-order' => [
                'title' => 'Wholesale Case Order',
                'summary' => 'Retailer case allocations with ship windows.',
                'body' => 'Wholesale jobs track SKUs, destinations, and payment status.',
                'image' => 'https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?auto=format&fit=crop&w=1600&q=80',
            ],
            'mead-making-workshop' => [
                'title' => 'Mead-Making Workshop',
                'summary' => 'Hands-on starter batches with sanitation coaching.',
                'body' => 'Workshops sync kit inventory to seat counts before class day.',
                'image' => 'https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=1600&q=80',
            ],
            'bottle-club-pickup' => [
                'title' => 'Bottle Club Pickup',
                'summary' => 'Member releases with pickup windows and invoices.',
                'body' => 'Club jobs show allocation, window, and payment in one place.',
                'image' => 'https://images.unsplash.com/photo-1551024709-8f23befc0f44?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
