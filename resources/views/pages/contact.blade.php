@extends('layouts.app')

@section('title', 'Contact - '.config('app.name'))
@section('meta_description', 'Contact '.config('app.name').'.')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Contact</h1>
        <p class="mt-2 text-sm text-slate-600">
            Have a question or suggestion? Send us a message.
        </p>

        <form method="POST" action="{{ route('contact') }}" class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-700" for="name">Name</label>
                    <input
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200"
                        required
                    />
                    @error('name')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700" for="email">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200"
                        required
                    />
                    @error('email')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium text-slate-700" for="message">Message</label>
                <textarea
                    id="message"
                    name="message"
                    rows="6"
                    class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200"
                    required
                >{{ old('message') }}</textarea>
                @error('message')
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-6 flex items-center justify-end gap-3">
                <button
                    type="submit"
                    class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
                >
                    Send message
                </button>
            </div>
        </form>
    </div>
@endsection

