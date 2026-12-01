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

        return back()->with('success', 'Thanks! Lalitforge will follow up within one business day.');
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
            'studio-skills-diagnostic' => [
                'title' => 'Studio Skills Diagnostic',
                'summary' => 'Baseline skills map before the first tutoring pack.',
                'body' => 'Lalitforge starts with a skills map so mentor hours hit gaps that defendable milestones need.',
                'image' => 'https://images.unsplash.com/photo-1460665e7080-6e52e81b53f1?auto=format&fit=crop&w=1600&q=80',
            ],
            'visual-methods-coaching' => [
                'title' => 'Visual Methods Coaching',
                'summary' => 'Concept rebuilds and practice sets by grade band.',
                'body' => 'STEM jobs store topic notes so the next mentor session builds on the last — not a cold restart.',
                'image' => 'https://images.unsplash.com/photo-1579762599550-15b009d8c9b4?auto=format&fit=crop&w=1600&q=80',
            ],
            'exhibition-review-block' => [
                'title' => 'Exhibition Review Block',
                'summary' => 'Decoding, fluency, and comprehension coaching.',
                'body' => 'Literature blocks pace survey synthesis without drowning the cohort timeline.',
                'image' => 'https://images.unsplash.com/photo-1516280448087-6c9a9242ba5f?auto=format&fit=crop&w=1600&q=80',
            ],
            'copernicus-lab-studio' => [
                'title' => 'Copernicus Lab Studio',
                'summary' => 'Supervised after-school work with start rituals.',
                'body' => 'Labs capture attendance and subject focus so parents see what got finished.',
                'image' => 'https://images.unsplash.com/photo-1540037874-d8cb065977b8?auto=format&fit=crop&w=1600&q=80',
            ],
            'graduate-visual-arts-cohort' => [
                'title' => 'Graduate Visual Arts Cohort',
                'summary' => 'Peer cohorts with shared goals and check-ins.',
                'body' => 'Cohorts keep attendance and homework checkpoints on the ERP enrollment record.',
                'image' => 'https://images.unsplash.com/photo-1516450360451-1bf255146e2b?auto=format&fit=crop&w=1600&q=80',
            ],
            'curator-progress-review' => [
                'title' => 'Curator Progress Review',
                'summary' => 'Monthly reviews with next-step goals.',
                'body' => 'Reviews attach score trends and classroom notes families can share with teachers.',
                'image' => 'https://images.unsplash.com/photo-1504384308090-c894fd50f36a?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
