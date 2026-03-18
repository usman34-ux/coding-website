<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Payments - UsmanTech</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('theme.css') }}">
</head>
<body class="min-h-screen bg-slate-950 text-white">
    <div class="max-w-7xl mx-auto p-6">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Payment Orders</h1>
            <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-cyan-300 text-cyan-200 px-4 py-2 font-semibold">Back to Dashboard</a>
        </div>

        @if(session('success'))
            <div class="mb-4 rounded-lg bg-emerald-500/20 border border-emerald-400/40 px-4 py-2 text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-2xl overflow-hidden border border-slate-800">
            <table class="w-full text-sm">
                <thead class="bg-slate-900">
                    <tr>
                        <th class="px-3 py-3 text-left">Order</th>
                        <th class="px-3 py-3 text-left">Customer</th>
                        <th class="px-3 py-3 text-left">Package</th>
                        <th class="px-3 py-3 text-left">Amount</th>
                        <th class="px-3 py-3 text-left">Method</th>
                        <th class="px-3 py-3 text-left">Status</th>
                        <th class="px-3 py-3 text-left">Update</th>
                    </tr>
                </thead>
                <tbody class="bg-slate-900/40">
                    @forelse($payments as $payment)
                        <tr class="border-t border-slate-800 align-top">
                            <td class="px-3 py-3">
                                #{{ $payment->id }}<br>
                                <span class="text-xs text-gray-400">{{ $payment->gateway_reference }}</span>
                            </td>
                            <td class="px-3 py-3">
                                {{ $payment->name }}<br>
                                <span class="text-xs text-gray-400">{{ $payment->email }}</span>
                            </td>
                            <td class="px-3 py-3">{{ $payment->package_name }}</td>
                            <td class="px-3 py-3">{{ $payment->currency }} {{ number_format($payment->amount, 2) }}</td>
                            <td class="px-3 py-3">{{ ucfirst($payment->payment_method) }}</td>
                            <td class="px-3 py-3">{{ ucfirst($payment->status) }}</td>
                            <td class="px-3 py-3">
                                <form action="{{ route('admin.payments.status', $payment) }}" method="POST" class="space-y-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="w-full rounded bg-slate-800 border border-slate-600 px-2 py-1">
                                        @foreach(['pending', 'paid', 'failed', 'cancelled'] as $status)
                                            <option value="{{ $status }}" {{ $payment->status === $status ? 'selected' : '' }}>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="notes" value="{{ $payment->notes }}" placeholder="Notes" class="w-full rounded bg-slate-800 border border-slate-600 px-2 py-1">
                                    <button class="rounded bg-cyan-400 text-slate-900 px-3 py-1 font-semibold">Save</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-300">No payment orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
