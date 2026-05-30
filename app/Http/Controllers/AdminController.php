<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\Offer;
use App\Models\Application;

class AdminController extends Controller
{
    /* ================= VENDORS ================= */

    public function vendors()
    {
        return Vendor::paginate(10);
    }

    public function storeVendor(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|min:2|max:255',
            'description' => 'nullable|string'
        ]);

        return Vendor::create($data);
    }


    /* ================= OFFERS ================= */

    public function offers()
    {
        return Offer::with('vendor')->paginate(10);
    }

    public function storeOffer(Request $r)
    {
        $data = $r->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'title' => 'required|min:3|max:255',
            'description' => 'required|string',
            'reward' => 'required|numeric|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'max_applications' => 'nullable|integer|min:1',
            'status' => 'required|in:draft,live,paused,closed'
        ]);

        return Offer::create($data);
    }

    public function updateOffer(Request $r, $id)
    {
        $offer = Offer::findOrFail($id);

        $data = $r->validate([
            'title' => 'sometimes|min:3|max:255',
            'description' => 'sometimes|string',
            'reward' => 'sometimes|numeric|min:1',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after:start_date',
            'max_applications' => 'nullable|integer|min:1',
            'status' => 'sometimes|in:draft,live,paused,closed'
        ]);

        $offer->update($data);

        return $offer;
    }


    /* ================= APPLICATIONS ================= */

    public function applications()
    {
        return Application::with('user', 'offer')->paginate(10);
    }

    public function updateApplication(Request $r, $id)
    {
        $app = Application::findOrFail($id);

        $data = $r->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        if ($app->status !== 'pending') {
            return response()->json([
                'msg' => 'Already processed'
            ], 400);
        }

        $app->update([
            'status' => $data['status'],
            'updated_by' => 'admin'
        ]);

        return $app;
    }
}
