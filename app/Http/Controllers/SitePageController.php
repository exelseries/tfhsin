<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Cause;
use App\Models\CmsPage;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\NgoProject;
use App\Models\PublicDocument;
use App\Models\Sponsor;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SitePageController extends Controller
{
    public function home(): View
    {
        return view('site.pages.index', $this->pagePayload('home') + [
            'causes' => Cause::query()
                ->where('status', 'active')
                ->latest('published_at')
                ->take(3)
                ->get(),
            'events' => Event::query()
                ->where('is_published', true)
                ->orderBy('starts_at')
                ->take(3)
                ->get(),
            'posts' => BlogPost::query()
                ->where('is_published', true)
                ->latest('published_at')
                ->take(3)
                ->get(),
            'teamMembers' => TeamMember::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->take(4)
                ->get(),
            'testimonials' => Testimonial::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->take(4)
                ->get(),
            'sponsors' => Sponsor::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'projects' => NgoProject::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->take(3)
                ->get(),
            'documents' => PublicDocument::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function homeModern(): View
    {
        return $this->home();
    }

    public function about(): View
    {
        return view('site.pages.about', $this->pagePayload('about') + [
            'teamMembers' => TeamMember::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->take(4)
                ->get(),
            'testimonials' => Testimonial::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->take(4)
                ->get(),
        ]);
    }

    public function causes(): View
    {
        return view('site.pages.causes', $this->pagePayload('causes') + [
            'pageTitle' => 'What We Do',
            'causes' => Cause::query()
                ->where('status', 'active')
                ->latest('published_at')
                ->get(),
            'testimonials' => Testimonial::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->take(4)
                ->get(),
            'posts' => BlogPost::query()
                ->where('is_published', true)
                ->latest('published_at')
                ->take(3)
                ->get(),
            'sponsors' => Sponsor::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }


    public function projects(): View
    {
        return view('site.pages.projects', $this->pagePayload('projects') + [
            'pageTitle' => 'Projects',
            'projects' => NgoProject::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->get(),
            'documents' => PublicDocument::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function project(NgoProject $project): View
    {
        abort_unless($project->is_published, 404);

        return view('site.pages.project-single', $this->pagePayload('projects') + [
            'pageTitle' => $project->title,
            'project' => $project,
            'projects' => NgoProject::query()
                ->where('is_published', true)
                ->whereKeyNot($project->getKey())
                ->orderBy('sort_order')
                ->take(3)
                ->get(),
        ]);
    }

    public function events(): View
    {
        return view('site.pages.event', $this->pagePayload('events') + [
            'pageTitle' => 'Events',
            'events' => Event::query()
                ->where('is_published', true)
                ->orderBy('starts_at')
                ->get(),
            'posts' => BlogPost::query()
                ->where('is_published', true)
                ->latest('published_at')
                ->take(3)
                ->get(),
        ]);
    }

    public function team(): View
    {
        return view('site.pages.team', $this->pagePayload('volunteers') + [
            'pageTitle' => 'Our Team',
            'teamMembers' => TeamMember::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function gallery(): View
    {
        return view('site.pages.gallery', $this->pagePayload('gallery') + [
            'pageTitle' => 'Gallery',
            'galleryItems' => GalleryItem::query()
                ->where('is_visible', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function blog(): View
    {
        return view('site.pages.blog-grid', $this->pagePayload('blog') + [
            'pageTitle' => 'News',
            'posts' => BlogPost::query()
                ->where('is_published', true)
                ->latest('published_at')
                ->get(),
        ]);
    }

    public function post(?BlogPost $post = null): View
    {
        abort_if($post !== null && ! $post->is_published, 404);

        $post ??= BlogPost::query()
            ->where('is_published', true)
            ->latest('published_at')
            ->firstOrFail();

        return view('site.pages.blog-single', $this->pagePayload('blog') + [
            'pageTitle' => $post->title,
            'post' => $post,
            'posts' => BlogPost::query()
                ->where('is_published', true)
                ->latest('published_at')
                ->take(5)
                ->get(),
            'testimonials' => Testimonial::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->take(4)
                ->get(),
        ]);
    }

    public function blogLeftSidebar(): View
    {
        return view('site.pages.blog-grid', $this->pagePayload('blog') + [
            'posts' => BlogPost::query()
                ->where('is_published', true)
                ->latest('published_at')
                ->get(),
        ]);
    }

    public function blogRightSidebar(): View
    {
        return view('site.pages.blog-grid', $this->pagePayload('blog') + [
            'posts' => BlogPost::query()
                ->where('is_published', true)
                ->latest('published_at')
                ->get(),
        ]);
    }

    public function contact(): View
    {
        return view('site.pages.contact', $this->pagePayload('contact'));
    }

    public function contactSubmit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($validated + [
            'source' => 'website_contact_form',
            'status' => 'new',
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
        ]);

        return back()->with('contact_status', 'Thank you. Your message has been received by the THSIN team.');
    }

    public function notFound(): View
    {
        return view('site.pages.404', $this->pagePayload('not-found'));
    }

    private function pagePayload(string $slug): array
    {
        $page = CmsPage::query()
            ->with(['sections' => fn ($query) => $query
                ->where('is_visible', true)
                ->orderBy('sort_order')])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();

        return [
            'page' => $page,
            'sections' => $page?->sections->keyBy('section_key') ?? collect(),
        ];
    }
}
