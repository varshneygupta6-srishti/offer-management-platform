<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use Illuminate\Support\Facades\Log;

class PostbackController extends Controller
{
    public function handle(Request $req)
    {
        // Validate input 
        $data = $req->validate([
            'token' => 'required|string',
            'status' => 'required|in:approved,rejected'
        ]);

        //  Find application
        $app = Application::where('tracking_token', $data['token'])->first();

        if (!$app) {
            Log::warning('Postback: Invalid token', [
                'token' => $data['token']
            ]);

            return response()->json([
                'msg' => 'Invalid token'
            ], 404);
        }

        //  Prevent duplicate updates
        if ($app->status !== 'pending') {
            Log::info('Postback ignored (already processed)', [
                'application_id' => $app->id,
                'current_status' => $app->status
            ]);

            return response()->json([
                'msg' => 'Already processed'
            ], 400);
        }

        //  Update application
        $app->update([
            'status' => $data['status'],
            'updated_by' => 'postback'
        ]);

        // Log success (important for audit/debug)
        Log::info('Postback success', [
            'application_id' => $app->id,
            'status' => $data['status']
        ]);

        return response()->json([
            'msg' => 'Application updated successfully'
        ]);
    }
}
