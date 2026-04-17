<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Credit;
use Illuminate\Http\Request;

class CreditController extends Controller
{
    public function getAllCredits(Request $request)
    {
        $credits = Credit::with('client')
            ->paginate(20);

        return response()->json($credits);
    }

    public function getCreditDetails($id)
    {
        $credit = Credit::with('client')
            ->where('id', $id)
            ->orWhere('ID_CREDIT', $id)
            ->orWhere('id_credit', $id)
            ->first();

        if (! $credit) {
            return response()->json(['message' => 'Credit not found'], 404);
        }

        return response()->json($credit);
    }
}
