<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tag;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'Tags fetched successfully',
            'data' => $tags,
        ], 200);
    }
}
