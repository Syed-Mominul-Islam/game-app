<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ChatUploadController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:51200'], // 50MB
        ]);

        $file = $request->file('file');
        $mime = $file->getMimeType();

        $folder = 'files';
        $kind = 'file';

        if (str_starts_with($mime, 'image/')) { $folder = 'images'; $kind = 'image'; }
        elseif (str_starts_with($mime, 'audio/')) { $folder = 'audio'; $kind = 'audio'; }
        elseif (str_starts_with($mime, 'video/')) { $folder = 'videos'; $kind = 'video'; }

        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path("chat_uploads/$folder"), $filename);

        $path = "chat_uploads/$folder/$filename";

        return response()->json([
            'success' => true,
            'data' => [
                'kind' => $kind,
                'path' => $path,
                'mime_type' => $mime,
                'size' => $file->getSize(),
                'url' => asset($path),
            ],
        ], 201);
    }
}

