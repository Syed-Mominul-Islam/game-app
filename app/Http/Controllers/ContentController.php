<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Content;


class ContentController extends Controller
{
    public function textIndex(Request $request)
    {
        $query = Content::with('user')
            ->where('type', 'text');

        // Search (title, content, user name)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Date filter
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [
                $request->from_date . ' 00:00:00',
                $request->to_date . ' 23:59:59',
            ]);
        }

        $contents = $query->latest()->paginate(20);

        return view('contents.text_index', compact('contents'));
    }

    /**
     * Show VIDEO contents
     */
    public function videoIndex(Request $request)
    {
        $query = Content::with('user')
            ->where('type', 'video');

        // Search (title, content, user name)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Date filter
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [
                $request->from_date . ' 00:00:00',
                $request->to_date . ' 23:59:59',
            ]);
        }

        $contents = $query->latest()->paginate(20);

        return view('contents.video_index', compact('contents'));
    }

 public function store(Request $request)
    {
        $request->validate([
            'title'   => 'nullable|string|max:255',
            'content' => 'nullable',
            'image'   => 'nullable|string',
            'type'    => 'required|in:text,video',
        ]);

        Content::create([
            'title'   => $request->title,
            'content' => $request->content,
            'image'   => $request->image,
            'type'    => $request->type,
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Content added successfully.');
    }

    /**
     * Show single content
     */
    public function show(Content $content)
    {
        return view('contents.show', compact('content'));
    }

    /**
     * Edit content
     */
    public function edit(Content $content)
    {
        return view('contents.edit', compact('content'));
    }

    /**
     * Update content
     */
    public function update(Request $request, Content $content)
    {
        $request->validate([
            'title'   => 'nullable|string|max:255',
            'content' => 'nullable',
            'image'   => 'nullable|string',
        ]);

        $content->update($request->only('title', 'content', 'image'));

        return redirect()->back()->with('success', 'Content updated successfully.');
    }

    /**
     * Delete content
     */
    public function destroy(Content $content)
    {
        $content->delete();
        return redirect()->back()->with('success', 'Content deleted successfully.');
    }

    
}
