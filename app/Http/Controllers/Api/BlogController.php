<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Notice;
use App\Models\Page;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function posts(Request $request)
    {
        $query = BlogPost::with(['category', 'user'])
            ->where('status', 'published');

        if ($request->has('district_id')) {
            $query->where('district_id', $request->district_id);
        }

        return response()->json(['status' => 'success', 'data' => $query->latest()->paginate(10)]);
    }

    public function post($slug)
    {
        $post = BlogPost::with(['category', 'user'])->where('slug', $slug)->firstOrFail();
        return response()->json(['status' => 'success', 'data' => $post]);
    }

    public function notices(Request $request)
    {
        $query = Notice::query();
        if ($request->has('district_id')) {
            $query->where('district_id', $request->district_id);
        }
        return response()->json(['status' => 'success', 'data' => $query->latest()->get()]);
    }

    public function page($slug)
    {
        $page = Page::where('slug', $slug)->where('status', 'published')->firstOrFail();
        return response()->json(['status' => 'success', 'data' => $page]);
    }
}
