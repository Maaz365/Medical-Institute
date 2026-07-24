<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        $query = News::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->status && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $news = $query->latest()->paginate(10);
        $pendingApplications = Application::where('status', 'Pending')->count();
        return view('admin.news.index', compact('news', 'pendingApplications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pendingApplications = Application::where('status', 'Pending')->count();
        return view('admin.news.create', compact('pendingApplications'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'short_description' => 'required|max:500',
            'image' => 'required|image',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
        ]);

        $data['slug'] = Str::slug($data['title']) . '-' . time();

        $data['image'] = $request
            ->file('image')
            ->store('news', 'public');

        News::create($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'News created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(News $news)
    {
        $pendingApplications = Application::where('status', 'Pending')->count();
        return view('admin.news.show', compact('news', 'pendingApplications'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(News $news)
    {
        $pendingApplications = Application::where('status', 'Pending')->count();
        return view('admin.news.edit', compact('news', 'pendingApplications'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, News $news)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'short_description' => 'required|max:500',
            'image' => 'nullable|image',
            'status' => 'required|in:draft,published',
        ]);

        // Update slug if title changed
        if ($news->title != $data['title']) {
            $data['slug'] = Str::slug($data['title']) . '-' . time();
        }

        // Upload new image if selected
        if ($request->hasFile('image')) {

            if ($news->image && Storage::disk('public')->exists($news->image)) {
                Storage::disk('public')->delete($news->image);
            }

            $data['image'] = $request->file('image')->store('news', 'public');
        }

        // Automatically handle published_at
        if ($data['status'] == 'published' && !$news->published_at) {
            $data['published_at'] = now();
        }

        if ($data['status'] == 'draft') {
            $data['published_at'] = null;
        }

        $news->update($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'News updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        if (
            $news->image &&
            Storage::disk('public')->exists($news->image)
        ) {
            Storage::disk('public')->delete($news->image);
        }
        $news->delete();
        return redirect()
            ->route('admin.news.index')
            ->with('success', 'News deleted successfully.');
    }
}
