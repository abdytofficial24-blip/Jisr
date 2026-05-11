@extends('layouts.app')

@section('title', 'Admin Login - '.config('app.name'))
@section('meta_description', 'Admin login for '.config('app.name').'.')

@section('content')
    <div class="mx-auto max-w-md">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Admin Login</h1>
        <p class="mt-2 text-sm text-slate-600">Enter the admin password to manage job listings.</p>

        <form method="POST" action="{{ route('admin.login.post') }}" class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700" for="password">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200"
                    required
                />
                @error('password')
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-6 flex items-center justify-end gap-3">
                <button
                    type="submit"
                    class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
                >
                    Sign in
                </button>
            </div>
        </form>
    </div>
@endsection

