@extends('layouts.app')

@section('title', 'Privacy Policy - '.config('app.name'))
@section('meta_description', 'Privacy Policy for '.config('app.name').'.')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Privacy Policy</h1>
        <p class="mt-2 text-sm text-slate-600">Last updated: {{ now()->toFormattedDateString() }}</p>

        <div class="mt-6 space-y-4 text-sm leading-7 text-slate-700">
            <p>
                This website provides job listings. We may display advertising in the future (e.g., Google AdSense).
                This policy explains what information we collect and how it may be used.
            </p>

            <h2 class="pt-2 text-base font-semibold text-slate-900">Information We Collect</h2>
            <ul class="list-disc space-y-1 pl-5">
                <li>Basic analytics data (such as pages visited) to improve the site.</li>
                <li>Information you submit through the Contact form.</li>
            </ul>

            <h2 class="pt-2 text-base font-semibold text-slate-900">Cookies and Advertising</h2>
            <p>
                In the future, third-party vendors (like Google) may use cookies to serve ads based on your visits to this
                site and other sites on the internet. If ads are enabled, users may be able to opt out of personalized
                advertising through Google’s ad settings.
            </p>

            <h2 class="pt-2 text-base font-semibold text-slate-900">Contact</h2>
            <p>
                If you have any questions about this policy, please use our
                <a class="font-medium text-slate-900 underline underline-offset-4" href="{{ route('contact') }}">Contact</a> page.
            </p>
        </div>
    </div>
@endsection

