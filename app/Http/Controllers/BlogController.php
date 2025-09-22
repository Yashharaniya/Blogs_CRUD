<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Tag;
use App\Models\BlogImage;
use App\Models\BlogLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        // Admin (id=1) can see all blogs, others only their own
        $query = Blog::with(['user', 'tags', 'images', 'links']);

        if (Auth::id() !== 1) {
            $query->where('user_id', Auth::id());
        }

        $blogs = $query->latest()->get();

        return view('blogs.index', compact('blogs'));
    }

    public function create()
    {
        $tags = Tag::all();
        return view('blogs.create', compact('tags'));
    }

 public function store(Request $request)
{
    try {
        $request->validate([
            'title'         => 'required|unique:blogs',
            'description'   => 'required|min:10',
            'tags'          => 'required|array',
            'images'        => 'nullable|array',
            'images.*'      => 'nullable|file|mimes:jpg,jpeg,png,gif|max:5120',
            'links.*.title' => 'required|string',
            'links.*.url'   => 'required|url',
        ]);

        $blog = \App\Models\Blog::create([
            'title'       => $request->title,
            'description' => $request->description,
            'user_id'     => auth()->id(),
        ]);

        // ✅ Tags
        if ($request->tags) {
            $blog->tags()->sync($request->tags);
        }

        // ✅ Images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('blogs', 'public');
                $blog->images()->create(['path' => $path]);
            }
        }

        // ✅ Links
        if ($request->links) {
            foreach ($request->links as $link) {
                $blog->links()->create([
                    'title' => $link['title'],
                    'url'   => $link['url'],
                ]);
            }
        }

        return redirect()->route('blogs.index')->with('success', 'Blog created!');
    } catch (\Exception $e) {
        dd($e->getMessage()); // 👈 show exact error
    }
}

    public function show(Blog $blog)
    {
        return view('blogs.show', compact('blog'));
    }

    public function edit(Blog $blog)
    {
        $tags = Tag::all();
        return view('blogs.create', compact('blog', 'tags'));
    }

    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title'       => 'required|unique:blogs,title,' . $blog->id,
            'description' => 'required|min:10',
            'tags'        => 'required|array',
            'images.*'    => 'image|mimes:jpg,jpeg,png|max:2048',
            'links.*.title' => 'required|string',
            'links.*.url'   => 'required|url',
        ]);

        $blog->update([
            'title'       => $request->title,
            'description' => $request->description,
        ]);

        $blog->tags()->sync($request->tags);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('blogs', 'public');
                $blog->images()->create(['path' => $path]);
            }
        }

        $blog->links()->delete();
        foreach ($request->links as $link) {
            $blog->links()->create([
                'title' => $link['title'],
                'url'   => $link['url'],
            ]);
        }

        return redirect()->route('blogs.index')->with('success', 'Blog updated.');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();
        return back()->with('success', 'Blog deleted.');
    }
}
