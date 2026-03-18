<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\PaymentOrder;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalAdmins' => User::where('is_admin', true)->count(),
            'totalMessages' => Contact::count(),
            'totalProjects' => Project::count(),
            'totalPayments' => PaymentOrder::count(),
            'recentMessages' => Contact::latest()->limit(5)->get(),
        ]);
    }

    public function messages()
    {
        $contacts = Contact::latest()->get();
        return view('admin.messages', compact('contacts'));
    }

    public function deleteMessage($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return back()->with('success', 'Message deleted successfully!');
    }

    public function users()
    {
        $users = User::latest()->get();
        return view('admin.users', compact('users'));
    }

    public function toggleAdmin(User $user)
    {
        $user->is_admin = !$user->is_admin;
        $user->save();

        return back()->with('success', 'User role updated successfully.');
    }

    public function payments()
    {
        $payments = PaymentOrder::latest()->get();
        return view('admin.payments', compact('payments'));
    }

    public function updatePaymentStatus(Request $request, PaymentOrder $payment)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,failed,cancelled',
            'notes' => 'nullable|string|max:2000',
        ]);

        $payment->update($validated);

        return back()->with('success', 'Payment status updated.');
    }
}
