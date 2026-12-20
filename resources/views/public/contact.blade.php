@extends('layouts.public')

@section('title', 'Contact — SmartStudent')

@section('content')
    <div class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-5">
            <div class="lg:col-span-2 space-y-5">
                <h1 class="text-3xl font-extrabold text-slate-900">Contact Administration</h1>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Need help with portal credentials, course registration windows, or academic records? Send a message directly to the system administrators.
                </p>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 space-y-3 text-sm">
                    <div>
                        <span class="block text-xs font-semibold uppercase text-slate-400">Support Email</span>
                        <span class="font-medium text-slate-800">{{ $contactEmail }}</span>
                    </div>
                    <div>
                        <span class="block text-xs font-semibold uppercase text-slate-400">Helpdesk Phone</span>
                        <span class="font-medium text-slate-800">{{ $contactPhone }}</span>
                    </div>
                    <div>
                        <span class="block text-xs font-semibold uppercase text-slate-400">Office Hours</span>
                        <span class="font-medium text-slate-800">Monday &ndash; Friday, 8:00 AM &ndash; 4:00 PM</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-3 rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs">
                @include('partials.alerts')

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700">Full Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Email Address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    </div>
                    <div>
                        <label for="subject" class="block text-sm font-medium text-slate-700">Subject</label>
                        <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-slate-700">Message</label>
                        <textarea id="message" name="message" rows="4" required
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-indigo-700 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
