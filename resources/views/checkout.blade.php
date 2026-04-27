@extends('layouts.app')

@section('content')

<div class="card text-center">
    <div class="card-body">
        <h3>Checkout</h3>
        <p>Amount: <strong>₹{{ $order->amount }}</strong></p>

        <button id="pay-btn" class="btn btn-success">Pay Now</button>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
var options = {
    "key": "{{ env('RAZORPAY_KEY') }}",
    "amount": "{{ $order->amount * 100 }}",
    "currency": "INR",
    "name": "Student App",
    "description": "Course Payment",
    "order_id": "{{ $order->order_id }}",

    "handler": function (response){
        window.location.href = "/payment-success?payment_id=" + response.razorpay_payment_id + "&order_id=" + response.razorpay_order_id;
    }
};

var rzp = new Razorpay(options);

document.getElementById('pay-btn').onclick = function(e){
    rzp.open();
    e.preventDefault();
}
</script>

@endsection