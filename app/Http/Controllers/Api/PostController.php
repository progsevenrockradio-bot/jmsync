<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StorePostRequest;
use App\Http\Requests\Api\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request): JsonResponse { return response()->json(Post::with(['category:id,name,slug','author:id,name'])->latest()->paginate($request->integer('per_page', 20))); }
    public function show(Post $post): JsonResponse { return response()->json($post->load(['category:id,name,slug','author:id,name'])); }
    public function store(StorePostRequest $request): JsonResponse { $data = $request->validated(); $data['user_id'] = $request->user('api-token')->id; return response()->json(Post::create($data)->fresh(['category:id,name,slug','author:id,name']), 201); }
    public function update(UpdatePostRequest $request, Post $post): JsonResponse { $post->update($request->validated()); return response()->json($post->fresh(['category:id,name,slug','author:id,name'])); }
}
