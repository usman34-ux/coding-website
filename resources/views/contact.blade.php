@extends('layout')

@section('title', 'Contact Us')

@section('content')
<section class="container mx-auto px-6 py-20 max-w-lg">
    <h1 class="text-4xl font-extrabold text-teal-600 mb-8 text-center">Contact Us</h1>
   <form action="/contact" method="POST" class="bg-yellow-50 p-8 rounded-xl shadow-xl space-y-4">

        @csrf
        <input 
            type="text" 
            name="name" 
            placeholder="Your Name" 
            class="w-full border border-gray-300 rounded-lg px-4 py-2 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-2 focus:ring-teal-500" 
            required
        >
        <input 
            type="email" 
            name="email" 
            placeholder="Your Email" 
            class="w-full border border-gray-300 rounded-lg px-4 py-2 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-2 focus:ring-teal-500" 
            required
        >
        <textarea 
            name="message" 
            rows="4" 
            placeholder="Your Message" 
            class="w-full border border-gray-300 rounded-lg px-4 py-2 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-2 focus:ring-teal-500" 
            required
        ></textarea>
        <button 
            type="submit" 
            class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 rounded-full transition"
        >
            Send Message
        </button>
    </form>
</section>
@endsection
