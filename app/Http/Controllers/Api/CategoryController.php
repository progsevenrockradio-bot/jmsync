<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(): JsonResponse { return response()->json(Category::orderBy('order')->get(['id','name','slug','type','description','order'])); }
    public function show(Category $category): JsonResponse { return response()->json($category); }
}
