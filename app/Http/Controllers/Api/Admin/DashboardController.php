<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Category;
use App\Models\ContactMessage;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'projects_count' => Project::count(),
                'projects_published' => Project::published()->count(),
                'projects_draft' => Project::where('is_published', false)->count(),
                'categories_count' => Category::count(),
                'messages_unread' => ContactMessage::unread()->count(),
                'messages_total' => ContactMessage::count(),
                'recent_projects' => Project::with('coverImage')
                    ->orderByDesc('created_at')
                    ->limit(5)
                    ->get(),
                'recent_messages' => ContactMessage::orderByDesc('created_at')
                    ->limit(5)
                    ->get(),
            ]
        ]);
    }
}