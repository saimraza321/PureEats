<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\orders;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index($user_id){
        $orders = orders::where('user_id',$user_id)->with('product')->get();
        // $orders = orders::where('user_id',$user_id)->get();
        return response()->json([
            'status' => 'success',
            'orders' => $orders
        ], 200);
    }
     public function cancelOrder($orderId)
    {
        // Find the order by ID
        $order = orders::find($orderId);

        // Check if the order exists
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // Update the status to 'canceled'
        $order->status = 'canceled';
        $order->save();

        return response()->json([
            'message' => 'Order status updated successfully',
            'order' => $order
        ]);
    }
}
