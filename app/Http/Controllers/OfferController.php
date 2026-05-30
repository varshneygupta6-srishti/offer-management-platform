<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offer;
use App\Models\Application;
use Illuminate\Support\Str;

class OfferController extends Controller
{
    /* ================= AVAILABLE OFFERS ================= */

    public function index()
    {
        return Offer::where('status', 'live')
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->withCount('applications') 
            ->paginate(10);
    }


    /* ================= APPLY ================= */

    public function apply($id)
    {
        $user = auth()->user();

        $offer = Offer::where('id', $id)
            ->where('status', 'live')
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->first();

        if (!$offer) {
            return response()->json([
                'msg' => 'Offer not available'
            ], 404);
        }

    
        $alreadyApplied = Application::where('user_id', $user->id)
            ->where('offer_id', $id)
            ->exists();

        if ($alreadyApplied) {
            return response()->json([
                'msg' => 'You already applied'
            ], 400);
        }

        //  limit check
        $count = Application::where('offer_id', $id)->count();

        if ($offer->max_applications && $count >= $offer->max_applications) {
            return response()->json([
                'msg' => 'Application limit reached'
            ], 400);
        }

        //  create application
        $application = Application::create([
            'user_id' => $user->id,
            'offer_id' => $id,
            'tracking_token' => (string) Str::uuid(),
            'status' => 'pending',
            'updated_by' => null
        ]);

        return response()->json([
            'msg' => 'Applied successfully',
            'data' => $application
        ]);
    }


    /* ================= MY APPLICATIONS ================= */

    public function myApplications()
    {
        return auth()->user()
            ->applications()
            ->with('offer')
            ->latest()
            ->paginate(10);
    }
}
