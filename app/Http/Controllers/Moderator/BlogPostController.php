<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BlogPostController extends Controller
{
    public function index()
    {
        $districtId = Auth::user()->district_id;
        $posts = BlogPost::where('district_id', $districtId)
            ->with('category')
            ->latest()
            ->paginate(15);

        return view('moderator.blog.index', compact('posts'));
    }

    public function create()
    {
        $categories = BlogCategory::all();
        return view('moderator.blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'category_id' => 'required|exists:blog_categories,id',
            'content' => 'required',
            'featured_image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        $validated['slug'] = Str::slug($request->title) . '-' . time();
        $validated['user_id'] = Auth::id();
        $validated['district_id'] = Auth::user()->district_id;

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('blog', 'public');
        }

        BlogPost::create($validated);

        return redirect()->route('moderator.blog.index')->with('success', 'Blog post created successfully.');
    }

    public function edit(BlogPost $blog)
    {
        if ($blog->district_id !== Auth::user()->district_id) {
            abort(403);
        }

        $categories = BlogCategory::all();
        return view('moderator.blog.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, BlogPost $blog)
    {
        if ($blog->district_id !== Auth::user()->district_id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|max:255',
            'category_id' => 'required|exists:blog_categories,id',
            'content' => 'required',
            'featured_image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('blog', 'public');
        }

        $blog->update($validated);

        return redirect()->route('moderator.blog.index')->with('success', 'Blog post updated.');
    }

    public function destroy(BlogPost $blog)
    {
        if ($blog->district_id !== Auth::user()->district_id) {
            abort(403);
        }

        $blog->delete();

        return redirect()->route('moderator.blog.index')->with('success', 'Blog post deleted.');
    }
}
