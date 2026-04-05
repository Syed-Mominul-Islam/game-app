<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    // =========================================================
    // TEXT POSTS
    // type = text
    // - save uploaded image path into: image
    // - save text body into: content
    // =========================================================

    // POST /api/posts  (form-data or JSON)
    public function storeText(Request $request)
    {
        $data = $request->validate([
            'title'   => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:5000'],
            'image'   => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'], // 10MB
        ]);

        $imagePath = null;

        // ✅ image upload -> public/social_media_image
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('social_media_image'), $filename);
            $imagePath = 'social_media_image/' . $filename;
        }

        $post = Content::create([
            'title'   => $data['title'] ?? null,
            'type'    => 'text',
            'content' => $data['content'], // text
            'image'   => $imagePath,       // image path
            'user_id' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Post created',
            'data' => [
                'id' => $post->id,
                'title' => $post->title,
                'type' => $post->type,
                'content' => $post->content,
                'image_path' => $post->image,
                'image_url'  => $post->image ? asset($post->image) : null,
                'created_at' => $post->created_at,
            ]
        ], 201);
    }

    // POST /api/posts/{id}
    public function updateText(Request $request, $id)
    {
        $post = Content::where('type', 'text')->findOrFail($id);
        $this->ensureOwner($request, $post);

        $data = $request->validate([
            'title'   => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string', 'max:5000'],
            'image'   => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'], // file upload
        ]);

        $imagePath = $post->image;

        // ✅ if new image uploaded, replace image path
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('social_media_image'), $filename);
            $imagePath = 'social_media_image/' . $filename;
        }

        $post->update([
            'title'   => array_key_exists('title', $data) ? $data['title'] : $post->title,
            'content' => array_key_exists('content', $data) ? $data['content'] : $post->content,
            'image'   => $imagePath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Post updated',
            'data' => [
                'id' => $post->id,
                'title' => $post->title,
                'type' => $post->type,
                'content' => $post->content,
                'image_path' => $post->image,
                'image_url'  => $post->image ? asset($post->image) : null,
                'created_at' => $post->created_at,
            ]
        ]);
    }

    // DELETE /api/posts/{id}
    public function destroyText(Request $request, $id)
    {
        $post = Content::where('type', 'text')->findOrFail($id);
        $this->ensureOwner($request, $post);

        $post->delete();

        return response()->json(['success' => true, 'message' => 'Post deleted']);
    }


    // =========================================================
    // VIDEO POSTS
    // type = video
    // - NO IMAGE at all
    // - upload video and save path into: content
    // - image column will be NULL
    // =========================================================

    // POST /api/videos (form-data: video required)
    public function storeVideo(Request $request)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'file', 'mimes:mp4,mov,avi,mkv,webm', 'max:102400'], // 100MB
        ]);

        $videoPath = null;

        // ✅ video upload -> public/social_media__video
        if ($request->hasFile('content')) {
            $file = $request->file('content');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('social_media__video'), $filename);
            $videoPath = 'social_media__video/' . $filename; // save relative path in content
        }

        $video = Content::create([
            'title'   => $data['title'] ?? null,
            'type'    => 'video',
            'content' => $videoPath, // ✅ video path stored in content
            'image'   => null,       // ✅ no image for video type
            'user_id' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Video created',
            'data' => [
                'id' => $video->id,
                'title' => $video->title,
                'type' => $video->type,
                'video_path' => $video->content,
                'video_url'  => $video->content ? asset($video->content) : null,
                'created_at' => $video->created_at,
            ]
        ], 201);
    }

    // POST /api/videos/{id} (form-data: video optional)
    public function updateVideo(Request $request, $id)
    {
        $video = Content::where('type', 'video')->findOrFail($id);
        $this->ensureOwner($request, $video);

        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'file', 'mimes:mp4,mov,avi,mkv,webm', 'max:102400'], // new video file
        ]);

        $videoPath = $video->content;

        // ✅ if new video uploaded, replace content path
        if ($request->hasFile('content')) {
            $file = $request->file('content');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('social_media__video'), $filename);
            $videoPath = 'social_media__video/' . $filename;
        }

        $video->update([
            'title'   => array_key_exists('title', $data) ? $data['title'] : $video->title,
            'content' => $videoPath,
            'image'   => null, // ✅ always null for video type
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Video updated',
            'data' => [
                'id' => $video->id,
                'title' => $video->title,
                'type' => $video->type,
                'video_path' => $video->content,
                'video_url'  => $video->content ? asset($video->content) : null,
                'created_at' => $video->created_at,
            ]
        ]);
    }

    // DELETE /api/videos/{id}
    public function destroyVideo(Request $request, $id)
    {
        $video = Content::where('type', 'video')->findOrFail($id);
        $this->ensureOwner($request, $video);

        $video->delete();

        return response()->json(['success' => true, 'message' => 'Video deleted']);
    }


    // =========================================================
    // LIST MY CONTENTS
    // =========================================================
    public function myContents(Request $request)
    {
        $contents = Content::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $contents->getCollection()->transform(function ($item) {
            return [
                'id' => $item->id,
                'title' => $item->title,
                'type' => $item->type,
                'content' => $item->content,

                // For video -> return url
                'content_url' => ($item->type === 'video' && $item->content) ? asset($item->content) : null,

                // For text -> return image url (if any)
                'image' => $item->image,
                'image_url' => $item->image ? asset($item->image) : null,

                'created_at' => $item->created_at,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $contents
        ]);
    }


    // ---------- Helper ----------
    private function ensureOwner(Request $request, Content $content): void
    {
        if ((int) $content->user_id !== (int) $request->user()->id) {
            abort(response()->json(['success' => false, 'message' => 'Forbidden'], 403));
        }
    }
}
