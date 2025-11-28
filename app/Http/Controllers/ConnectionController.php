<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Connection;

class ConnectionController extends Controller
{
    // Send friend request
    public function sendRequest(Request $request)
    {
        $request->validate([
            'connected_user_id' => 'required|exists:users,id',
        ]);

        $user = $request->user();
        $connectedUserId = $request->connected_user_id;

        if ($user->id == $connectedUserId) {
            return response()->json(['message' => 'Cannot send request to yourself'], 422);
        }

        // Check existing request
        $existing = Connection::where('user_id', $user->id)
                              ->where('connected_user_id', $connectedUserId)
                              ->first();

        if ($existing) {
            return response()->json(['message' => 'Request already sent or friend exists'], 422);
        }

        // Create request
        Connection::create([
            'user_id' => $user->id,
            'connected_user_id' => $connectedUserId,
            'status' => 'pending',
        ]);

        return response()->json(['message' => 'Friend request sent']);
    }

    // Accept friend request
public function acceptRequest(Request $request)
{
    $request->validate([
        'request_id' => 'required|integer',
    ]);

    $connection = \App\Models\Connection::find($request->request_id);

    if (! $connection) {
        return response()->json(['message' => 'Connection request not found'], 404);
    }

    // Only the receiver can accept
    if ($connection->connected_user_id != $request->user()->id) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $connection->status = 'accepted';
    $connection->save();

    return response()->json(['message' => 'Friend request accepted']);
}


    // Reject friend request
    public function rejectRequest(Request $request)
    {
        $request->validate([
            'request_id' => 'required|exists:connections,id',
        ]);

        $connection = Connection::findOrFail($request->request_id);

        // Only receiver can reject
        if ($connection->connected_user_id != $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $connection->status = 'rejected';
        $connection->save();

        return response()->json(['message' => 'Friend request rejected']);
    }

    // List pending requests for user
    public function pendingRequests(Request $request)
    {
        $requests = Connection::where('connected_user_id', $request->user()->id)
                              ->where('status', 'pending')
                              ->with('user') // sender info
                              ->get();

        return response()->json($requests);
    }
}


