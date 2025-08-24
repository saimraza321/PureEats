<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\orders;

class CheckoutController extends Controller
{
    public function createOrder(Request $request)
    {
        // Validate the input data
        $request->validate([
            'user_id' => 'required|integer',
            'card_number' => 'required|string',
            'expiry_date' => 'required|string',
            'payment_method' => 'required|string',
            'cvv' => 'required|string',
            'total_amount_paid' => 'required|numeric',
        ]);

        // Create the order
        $order =    orders::create([
            'user_id' => $request->user_id,
            'card_number' => $request->card_number,
            'expiry_date' => $request->expiry_date,
            'payment_method' => $request->payment_method,
            'cvv' => $request->cvv,
            'total_amount_paid' => $request->total_amount_paid,
        ]);

        return response()->json([
            'status' => 'success',
            'order' => $order
        ], 200);
    }
    }

