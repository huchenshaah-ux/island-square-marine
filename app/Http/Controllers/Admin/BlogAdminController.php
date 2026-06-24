<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogAdminController extends Controller
{
    public function index()
    {
        $posts = BlogPost::latest()->paginate(20);

        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.blog.form', ['post' => new BlogPost]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatePost($request);
        $validated['slug'] = Str::slug($validated['title_en']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('blog', 'public');
        }

        BlogPost::create($validated);

        return redirect()->route('admin.blog.index')->with('success', 'Post created.');
    }

    public function edit(BlogPost $blog)
    {
        return view('admin.blog.form', ['post' => $blog]);
    }

    public function update(Request $request, BlogPost $blog)
    {
        $validated = $this->validatePost($request);

        if ($request->hasFile('image')) {
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $validated['image'] = $request->file('image')->store('blog', 'public');
        }

        $blog->update($validated);

        return redirect()->route('admin.blog.index')->with('success', 'Post updated.');
    }

    public function destroy(BlogPost $blog)
    {
        $blog->delete();

        return redirect()->route('admin.blog.index')->with('success', 'Post deleted.');
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title_en' => 'required|string|max:255',
            'title_dv' => 'nullable|string|max:255',
            'excerpt_en' => 'nullable|string',
            'excerpt_dv' => 'nullable|string',
            'content_en' => 'required|string',
            'content_dv' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'image' => 'nullable|image|max:5120',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]) + [
            'is_published' => $request->boolean('is_published'),
        ];
    }
}
