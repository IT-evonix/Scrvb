<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the home page.
     */
    public function home(): View
    {
        return view('pages.home');
    }

    /**
     * Display the About Us placeholder page.
     */
    public function about(): View
    {
        return $this->placeholder('About Us');
    }

    /**
     * Display the Research placeholder page.
     */
    public function research(): View
    {
        return $this->placeholder('Research');
    }

    /**
     * Display the Facilities placeholder page.
     */
    public function facilities(): View
    {
        return $this->placeholder('Facilities');
    }

    /**
     * Display the Services placeholder page.
     */
    public function services(): View
    {
        return $this->placeholder('Services');
    }

    /**
     * Display the Collaborations placeholder page.
     */
    public function collaborations(): View
    {
        return $this->placeholder('Collaborations');
    }

    /**
     * Display the Faculty page.
     */
    public function faculty(): View
    {
        return view('pages.faculty', [
            'faculty' => config('site.faculty'),
        ]);
    }

    /**
     * Display the Director profile page.
     */
    public function director(): View
    {
        return view('pages.leadership', [
            'leader' => config('site.leadership.director'),
        ]);
    }

    /**
     * Display the Deputy Director profile page.
     */
    public function deputyDirector(): View
    {
        return view('pages.leadership', [
            'leader' => config('site.leadership.deputy_director'),
        ]);
    }

    /**
     * Display the News & Events listing page.
     */
    public function newsEvents(): View
    {
        $baseItems = config('site.news');
        $items = [];

        for ($cycle = 0; $cycle < 4; $cycle++) {
            foreach ($baseItems as $item) {
                $badge = $item['type'];

                $items[] = array_merge($item, [
                    'badge' => $badge,
                    'badge_class' => strtolower($badge),
                    'url' => route('news-events.show', $item['slug']),
                ]);
            }
        }

        return view('pages.news-events', [
            'items' => $items,
        ]);
    }

    /**
     * Display a single news or event detail page.
     */
    public function showNewsEvent(string $slug): View
    {
        $entries = collect(config('site.news_events_featured', []))
            ->merge(config('site.news'))
            ->keyBy('slug');

        $item = $entries->get($slug);

        abort_unless(is_array($item), 404);

        $item['badge_class'] = strtolower($item['type']);

        $recent = $entries->take(4)->map(function (array $entry): array {
            $entry['badge_class'] = strtolower($entry['type']);

            return $entry;
        })->values()->all();

        return view('pages.news-event-detail', [
            'item' => $item,
            'recent' => $recent,
        ]);
    }

    /**
     * Display the Contact Us page.
     */
    public function contact(): View
    {
        return view('pages.contact');
    }

    /**
     * Validate and acknowledge a Contact Us form submission.
     */
    public function submitContact(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        return redirect()
            ->route('contact')
            ->withFragment('contact-form')
            ->with('status', 'Thank you for reaching out. Our team will get back to you shortly.');
    }

    /**
     * Render the shared placeholder view for inner pages that are not designed yet.
     */
    private function placeholder(string $title): View
    {
        return view('pages.placeholder', [
            'title' => $title,
        ]);
    }
}
