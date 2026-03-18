@extends('layout')

@section('title', 'Contact Us')

@section('content')
<section class="relative py-24 px-4 sm:px-6 md:px-12 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_10%_15%,rgba(34,211,238,.2),transparent_32%),radial-gradient(circle_at_88%_12%,rgba(59,130,246,.15),transparent_35%)]"></div>
    <div class="relative max-w-6xl mx-auto text-center fade-scroll">
        <p class="inline-flex rounded-full bg-cyan-500/20 border border-cyan-300/40 px-4 py-1 text-xs uppercase tracking-[0.2em] text-cyan-100">Contact</p>
        <h1 class="mt-5 text-4xl sm:text-5xl md:text-6xl font-extrabold">Let's Build Your <span class="text-cyan-300">Next Project</span></h1>
        <p class="mt-4 text-slate-300 max-w-3xl mx-auto text-lg">Share your requirements and get a practical plan, estimated timeline and budget guidance.</p>
    </div>
</section>

<section class="py-8 px-4 sm:px-6 md:px-12">
    <div class="max-w-6xl mx-auto grid lg:grid-cols-5 gap-8 items-start">
        <div class="lg:col-span-2 space-y-5">
            <article class="fade-scroll rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-2xl font-bold">Contact Details</h2>
                <div class="mt-5 space-y-4 text-slate-200">
                    <p><span class="text-cyan-200">Email:</span> usmanch0787@gmail.com</p>
                    <p><span class="text-cyan-200">Phone:</span> +92 302 0828034</p>
                    <p><span class="text-cyan-200">Location:</span> Pakistan</p>
                </div>
                <a href="https://wa.me/923020828034?text=Hello%20UsmanTech%21%20I%20want%20to%20discuss%20a%20project." target="_blank" class="inline-flex mt-6 rounded-full bg-green-500 px-6 py-3 font-semibold text-white hover:bg-green-600 transition">Chat on WhatsApp</a>
            </article>

            <article class="fade-scroll rounded-2xl border border-white/10 bg-white/5 p-6">
                <h3 class="text-xl font-bold">What You Can Expect</h3>
                <ul class="mt-4 space-y-2 text-sm text-slate-300">
                    <li>Clear scope and requirement discussion</li>
                    <li>Transparent estimate and timeline</li>
                    <li>Step-by-step execution plan</li>
                </ul>
            </article>
        </div>

        <div class="lg:col-span-3 fade-scroll">
            <form id="contactForm" action="{{ route('contact.submit') }}" method="POST" class="rounded-3xl border border-white/10 bg-white/5 p-7 md:p-9 space-y-5">
                @csrf

                @if(session('success'))
                    <div class="rounded-xl border border-emerald-300 bg-emerald-100/90 px-4 py-3 text-emerald-900">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="rounded-xl border border-red-300 bg-red-100/90 px-4 py-3 text-red-900">
                        <p class="font-semibold mb-1">Please fix the following:</p>
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-semibold text-slate-100 mb-2">Your Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" maxlength="255" required class="w-full border border-white/20 rounded-xl px-5 py-3 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400 bg-slate-900/60" placeholder="Enter your name">
                    @error('name')
                        <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-100 mb-2">Your Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" maxlength="255" required class="w-full border border-white/20 rounded-xl px-5 py-3 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400 bg-slate-900/60" placeholder="Enter your email">
                    @error('email')
                        <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-100 mb-2">Message</label>
                    <textarea id="messageField" name="message" rows="5" maxlength="2000" required class="w-full border border-white/20 rounded-xl px-5 py-3 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400 bg-slate-900/60" placeholder="Write your message here...">{{ old('message') }}</textarea>
                    <div class="mt-1 text-xs text-slate-400 text-right">
                        <span id="messageCount">{{ strlen(old('message', '')) }}</span>/2000
                    </div>
                    @error('message')
                        <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <button id="contactSubmitBtn" type="submit" class="w-full rounded-full bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold py-4 transition">
                    <span id="contactSubmitText">Send Message</span>
                </button>
            </form>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contactForm');
    const submitBtn = document.getElementById('contactSubmitBtn');
    const submitText = document.getElementById('contactSubmitText');
    const messageField = document.getElementById('messageField');
    const messageCount = document.getElementById('messageCount');

    if (messageField && messageCount) {
        messageField.addEventListener('input', () => {
            messageCount.textContent = String(messageField.value.length);
        });
    }

    if (form && submitBtn && submitText) {
        form.addEventListener('submit', () => {
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-70', 'cursor-not-allowed');
            submitText.textContent = 'Sending...';
        });
    }
});
</script>
@endsection
