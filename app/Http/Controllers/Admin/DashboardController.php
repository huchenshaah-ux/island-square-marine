<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Quotation;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'projects' => Project::count(),
                'services' => Service::count(),
                'quotations' => Quotation::where('status', 'pending')->count(),
                'messages' => ContactMessage::where('is_read', false)->count(),
                'posts' => BlogPost::count(),
            ],
            'recentQuotations' => Quotation::latest()->take(5)->get(),
            'recentMessages' => ContactMessage::latest()->take(5)->get(),
        ]);
    }
}
