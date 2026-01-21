<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class AdminController extends Controller
{
    private $admin_email = 'admin@usmanbusiness.com';
    private $admin_password = 'admin123'; // simple password, later hash kar sakte ho

    // Login form
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // Login submit
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($request->email === $this->admin_email && $request->password === $this->admin_password) {
            $request->session()->put('is_admin', true);
            return redirect()->route('admin.messages');
        }

        return back()->with('error', 'Invalid credentials!');
    }

    // Logout
    public function logout(Request $request)
    {
        $request->session()->forget('is_admin');
        return redirect()->route('admin.login');
    }

    // Show messages
    public function messages()
    {
        $contacts = Contact::latest()->get();
        return view('admin.messages', compact('contacts'));
    }

    // Delete message
    public function deleteMessage($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return back()->with('success', 'Message deleted successfully!');
    }
}
