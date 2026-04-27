<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Order;
use App\Course;
use Illuminate\Support\Facades\Auth;
use Razorpay\Api\Api;

class OrderController extends Controller
{
   public function buy($course_id)
{
    $course = Course::findOrFail($course_id);

    $order = Order::create([
        'user_id' => Auth::id(),
        'course_id' => $course->id,
        'amount' => $course->price,
        'status' => 'pending'
    ]);

    return redirect('/checkout/'.$order->id);
}

// public function checkout($order_id)
// {
//     $order = Order::findOrFail($order_id);
//     return view('checkout', compact('order'));
// }

public function checkout($order_id)
{
    $order = Order::findOrFail($order_id);

    $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

    $razorpayOrder = $api->order->create([
        'receipt' => $order->id,
        'amount' => $order->amount * 100, // paise
        'currency' => 'INR'
    ]);

    $order->update([
        'order_id' => $razorpayOrder['id']
    ]);

    return view('checkout', compact('order', 'razorpayOrder'));
}

public function paymentSuccess(Request $request)
{
    $order = Order::where('order_id', $request->order_id)->first();

    if ($order) {
        $order->update([
            'payment_id' => $request->payment_id,
            'status' => 'success'
        ]);
    }

    return "Payment Successful!";
}
}