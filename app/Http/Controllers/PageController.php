<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\TimelineEvent;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'featuredProjects' => Project::where('is_featured', true)->where('is_active', true)->latest()->take(6)->get(),
            'services' => Service::where('is_active', true)->orderBy('sort_order')->take(6)->get(),
            'testimonials' => Testimonial::where('is_active', true)->orderBy('sort_order')->take(3)->get(),
        ]);
    }

    public function about()
    {
        return view('pages.about', [
            'teamMembers' => \App\Models\TeamMember::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function services()
    {
        return view('pages.services', [
            'services' => Service::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function serviceShow(string $slug)
    {
        $service = Service::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('pages.service-show', compact('service'));
    }

    public function projects()
    {
        return view('pages.projects', [
            'projects' => Project::where('is_active', true)->latest()->get(),
            'categories' => Project::categories(),
        ]);
    }

    public function projectShow(string $slug)
    {
        $project = Project::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('pages.project-show', compact('project'));
    }

    public function journey()
    {
        return view('pages.journey', [
            'events' => TimelineEvent::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function testimonials()
    {
        return view('pages.testimonials', [
            'testimonials' => Testimonial::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function news()
    {
        return view('pages.news', [
            'posts' => BlogPost::where('is_published', true)->latest('published_at')->paginate(9),
        ]);
    }

    public function newsShow(string $slug)
    {
        $post = BlogPost::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('pages.news-show', compact('post'));
    }

    public function switchLocale(string $locale)
    {
        if (in_array($locale, ['en', 'dv'])) {
            session(['locale' => $locale]);
        }

        return back();
    }
}
