<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reaction;

class ReactionController extends Controller
{
    public function index()
    {
        $reactions = Reaction::latest()->get();

        return response()->json([
            'status'  => true,
            'message' => 'Reactions fetched successfully',
            'data'    => $reactions,
        ], 200);
    }
}
