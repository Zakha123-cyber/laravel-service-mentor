<?php

namespace App\Http\Controllers;

use App\Models\Mentor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MentorController extends Controller
{
    public function index(): JsonResponse
    {
        $mentors = Mentor::all();

        return response()->json([
            'success' => true,
            'message' => 'Data mentor berhasil diambil.',
            'data'    => $mentors,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'profile'    => 'required|url|max:2048',
            'email'      => 'required|email|unique:mentors,email|max:255',
            'profession' => 'required|string|max:255',
        ]);

        $mentor = Mentor::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Mentor berhasil dibuat.',
            'data'    => $mentor,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $mentor = Mentor::find($id);

        if (! $mentor) {
            return response()->json([
                'success' => false,
                'message' => 'Mentor tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail mentor berhasil diambil.',
            'data'    => $mentor,
        ], 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $mentor = Mentor::find($id);

        if (! $mentor) {
            return response()->json([
                'success' => false,
                'message' => 'Mentor tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        $validated = $request->validate([
            'name'       => 'sometimes|required|string|max:255',
            'profile'    => 'sometimes|required|url|max:2048',
            'email'      => 'sometimes|required|email|unique:mentors,email,' . $mentor->id . '|max:255',
            'profession' => 'sometimes|required|string|max:255',
        ]);

        $mentor->update($validated);
        $mentor->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Mentor berhasil diperbarui.',
            'data'    => $mentor,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $mentor = Mentor::find($id);

        if (! $mentor) {
            return response()->json([
                'success' => false,
                'message' => 'Mentor tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        $mentor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mentor berhasil dihapus.',
            'data'    => null,
        ], 200);
    }
}
