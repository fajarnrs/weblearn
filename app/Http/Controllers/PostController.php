<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostView;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of published posts.
     */
    public function index(Request $request)
    {
        $query = Post::where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->with(['author', 'category'])
            ->withCount('views');
        
        // Filter by category if requested
        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }
        
        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }
        
        $posts = $query->latest('published_at')->paginate(12);
        
        // Get all categories for filter
        $categories = \App\Models\Category::has('posts')->withCount('posts')->orderBy('order')->get();
        
        return view('posts.index', compact('posts', 'categories'));
    }

    /**
     * Display the specified post.
     */
    public function show($slug)
    {
        $post = Post::where('slug', $slug)
            ->where('is_published', true)
            ->with('author')
            ->withCount('views')
            ->firstOrFail();
        
        // Track view - only count once per IP per post per day
        $sessionKey = 'post_viewed_' . $post->id;
        
        if (!session()->has($sessionKey)) {
            // Check if this IP already viewed today
            $alreadyViewed = PostView::where('post_id', $post->id)
                ->where('ip_address', request()->ip())
                ->whereDate('viewed_at', today())
                ->exists();
            
            if (!$alreadyViewed) {
                PostView::create([
                    'post_id' => $post->id,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'viewed_at' => now(),
                ]);
            }
            
            // Mark as viewed in session (lasts until browser closed)
            session()->put($sessionKey, true);
        }
        
        // Get related posts
        $relatedPosts = Post::where('is_published', true)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();
        
        return view('posts.show', compact('post', 'relatedPosts'));
    }
}
