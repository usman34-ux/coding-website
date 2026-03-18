<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Project;
use App\Mail\ContactAutoReplyMail;
use App\Mail\ContactReceivedAdminMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function home() {
        $featuredProjects = Project::whereNotNull('published_at')
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->limit(6)
            ->get();

        return view('home', compact('featuredProjects'));
    }

    public function about() {
        return view('about');
    }

    public function services() {
        return view('services');
    }

    public function contact() {
        return view('contact');
    }

    public function portfolio() {
        $projects = Project::whereNotNull('published_at')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->get();

        return view('portfolio', compact('projects'));
    }

    // Ye function contact form submit handle karega
    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $contact = Contact::create($validated);

        try {
            Mail::to(config('mail.contact_receiver'))->send(new ContactReceivedAdminMail($contact));
            Mail::to($contact->email)->send(new ContactAutoReplyMail($contact));
        } catch (\Throwable $e) {
            Log::warning('Contact mail notification failed', [
                'error' => $e->getMessage(),
                'contact_id' => $contact->id,
            ]);
        }

        return back()->with('success', 'Thank you! We will contact you soon');
    }
    public function send(Request $request) {
    $request->validate([
        'name'=>'required|string|max:255',
        'email'=>'required|email',
        'message'=>'required|string',
    ]);

    // Save message in DB or send email

    return back()->with('success', 'Thank you! We will contact you soon.');
}

}
