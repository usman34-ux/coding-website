<?php

namespace App\Http\Controllers;

use App\Models\PaymentOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function create()
    {
        return view('payments.create', [
            'packages' => config('payments.packages', []),
            'currency' => config('payments.currency', 'PKR'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'package' => 'required|string',
            'payment_method' => 'required|in:jazzcash,easypaisa,stripe,paypal',
        ]);

        $package = config('payments.packages.'.$validated['package']);
        if (!$package) {
            return back()->withErrors(['package' => 'Invalid package selected.'])->withInput();
        }

        $order = PaymentOrder::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'package_name' => $package['name'],
            'amount' => $package['amount'],
            'currency' => config('payments.currency', 'PKR'),
            'payment_method' => $validated['payment_method'],
            'gateway_reference' => strtoupper(Str::random(10)),
            'status' => 'pending',
        ]);

        $gatewayLink = config('payments.gateway_links.'.$validated['payment_method']);
        if (!empty($gatewayLink)) {
            $query = http_build_query([
                'order_id' => $order->id,
                'reference' => $order->gateway_reference,
                'amount' => $order->amount,
                'currency' => $order->currency,
                'email' => $order->email,
            ]);

            return redirect()->away($gatewayLink.(str_contains($gatewayLink, '?') ? '&' : '?').$query);
        }

        return redirect()->route('payment.success', $order)->with('success', 'Order created. Please complete payment.');
    }

    public function success(PaymentOrder $order)
    {
        return view('payments.success', compact('order'));
    }
}
