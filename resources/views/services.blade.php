@extends('layout')

@section('title', 'Services')

@section('content')
<section class="container mx-auto px-6 py-20">
    <h1 class="text-4xl font-extrabold text-center text-teal-600 mb-12">Our Services</h1>
    <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-white p-8 rounded-xl shadow-xl hover:shadow-2xl transition transform hover:-translate-y-2 text-center">
            <h2 class="text-2xl font-bold mb-3 text-teal-600">Web Development</h2>
            <p>Create responsive, modern, and fast websites tailored for your business needs.</p>
        </div>
        <div class="bg-white p-8 rounded-xl shadow-xl hover:shadow-2xl transition transform hover:-translate-y-2 text-center">
            <h2 class="text-2xl font-bold mb-3 text-teal-600">Mobile App Development</h2>
            <p>Design and build iOS & Android applications with user-friendly interfaces and smooth performance.</p>
        </div>
        <div class="bg-white p-8 rounded-xl shadow-xl hover:shadow-2xl transition transform hover:-translate-y-2 text-center">
            <h2 class="text-2xl font-bold mb-3 text-teal-600">UI/UX Design</h2>
            <p>Create engaging user experiences with modern interface design that drives results.</p>
        </div>
    </div>
</section>
@endsection
