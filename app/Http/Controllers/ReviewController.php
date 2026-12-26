<?php
namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\HotelRoom;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Review::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number' => 'required|string|max:10',
            'reviewer_name' => 'nullable|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $token = $request->header('X-Guest-Token');

        $room = HotelRoom::where('room_number', $validated['room_number'])
            ->where('guest_access_token', $token)
            ->where('is_active', true)
            ->first();

        if (!$token || !$room) {
            return response()->json([
                'message' => 'Invalid room access token.'
            ], 403);
        }

        $validated['source'] = 'aljabri';

        $review = Review::create($validated);

        return response()->json([
            'message' => 'Review submitted successfully.',
            'data' => $review
        ], 201);
    }
}
