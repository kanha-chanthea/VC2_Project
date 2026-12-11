<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityNote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityNoteController extends Controller
{
    public function index(Activity $activity): JsonResponse
    {
        $notes = $activity->notes()
            ->with('user:id,name')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn ($note) => [
                'id' => $note->id,
                'activity_id' => $note->activity_id,
                'content' => $note->content,
                'created_by' => $note->user->name,
                'created_at' => $note->created_at,
                'updated_at' => $note->updated_at,
                'edit_history' => $note->edit_history ?? [],
            ]);

        return response()->json(['data' => $notes]);
    }

    public function store(Request $request, Activity $activity): JsonResponse
    {
        $data = $request->validate([
            'content' => 'required|string|max:50000',
        ]);

        $note = $activity->notes()->create([
            'user_id' => $request->user()->id,
            'content' => $data['content'],
            'edit_history' => [],
        ]);

        $note->load('user:id,name');

        return response()->json([
            'data' => [
                'id' => $note->id,
                'activity_id' => $note->activity_id,
                'content' => $note->content,
                'created_by' => $note->user->name,
                'created_at' => $note->created_at,
                'updated_at' => $note->updated_at,
                'edit_history' => [],
            ],
        ], 201);
    }

    public function update(Request $request, ActivityNote $note): JsonResponse
    {
        $data = $request->validate([
            'content' => 'required|string|max:50000',
        ]);

        $oldContent = $note->content;
        $history = $note->edit_history ?? [];
        $history[] = [
            'content' => $oldContent,
            'edited_at' => now()->toISOString(),
            'edited_by' => $request->user()->name,
        ];

        $note->update([
            'content' => $data['content'],
            'edit_history' => $history,
        ]);

        $note->load('user:id,name');

        return response()->json([
            'data' => [
                'id' => $note->id,
                'activity_id' => $note->activity_id,
                'content' => $note->content,
                'created_by' => $note->user->name,
                'created_at' => $note->created_at,
                'updated_at' => $note->updated_at,
                'edit_history' => $history,
            ],
        ]);
    }

    public function destroy(ActivityNote $note): JsonResponse
    {
        $note->update(['is_deleted' => true]);
        return response()->json(['message' => 'Note deleted.']);
    }
}
