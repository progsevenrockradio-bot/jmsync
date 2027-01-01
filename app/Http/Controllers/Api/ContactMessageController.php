<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function index(Request $request): JsonResponse { return response()->json(ContactMessage::latest()->paginate($request->integer('per_page', 20))); }
    public function show(ContactMessage $contactMessage): JsonResponse { return response()->json($contactMessage); }
    public function update(Request $request, ContactMessage $contactMessage): JsonResponse
    {
        $validated = $request->validate(['read' => ['required','boolean']]);
        $validated['read'] ? $contactMessage->markAsRead() : $contactMessage->update(['read' => false, 'read_at' => null]);
        return response()->json($contactMessage->fresh());
    }
}
