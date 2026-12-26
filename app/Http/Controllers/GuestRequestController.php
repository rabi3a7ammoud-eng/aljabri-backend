<?php

namespace App\Http\Controllers;

use App\Models\GuestRequest;
use App\Models\HotelRoom;
use Illuminate\Http\Request;

class GuestRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    return response()->json([
        'data' => GuestRequest::latest()->get()
    ]);
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

  public function guestIndex(Request $request)
{
    $validated = $request->validate([
        'room_number' => 'required|string|max:10',
    ]);

    $room = HotelRoom::where('room_number', $validated['room_number'])
        ->where('guest_access_token', $request->header('X-Guest-Token'))
        ->where('is_active', true)
        ->first();

    if (!$room) {
        return response()->json([
            'message' => 'Invalid room access token'
        ], 403);
    }

    $requests = GuestRequest::where('room_number', $room->room_number)
        ->latest()
        ->get();

    return response()->json([
        'data' => $requests
    ]);
}
    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    $validated = $request->validate([
        'room_number' => 'required|string|max:10',
        'service' => 'required|string|max:50',
        'details' => 'nullable|string|max:1000',
    ]);

    $room = HotelRoom::where('room_number', $validated['room_number'])
        ->where('guest_access_token', $request->header('X-Guest-Token'))
        ->where('is_active', true)
        ->first();

    if (!$room) {
        return response()->json([
            'message' => 'Invalid room access token'
        ], 403);
    }

   $validated['room_number'] = $room->room_number;

$guestRequest = GuestRequest::create($validated);

    return response()->json([
        'message' => 'Request received successfully',
        'data' => $guestRequest
    ], 201);
}
    /**
     * Display the specified resource.
     */
    public function show(GuestRequest $guestRequest)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GuestRequest $guestRequest)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GuestRequest $guestRequest)
{
    $validated = $request->validate([
        'status' => 'required|in:pending,in_progress,completed,cancelled',
    ]);

    $guestRequest->update($validated);

    return response()->json([
        'message' => 'Request status updated successfully',
        'data' => $guestRequest
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(GuestRequest $guestRequest)
{
    $guestRequest->delete();

    return response()->json([
        'message' => 'Request deleted successfully'
    ]);
}
}
