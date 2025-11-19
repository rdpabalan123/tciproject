{{-- resources/views/gov-links.blade.php --}}
@extends('layouts.app') {{-- Adjust if your layout is named differently --}}

@section('title', 'Government Links')

@section('content')
<div class="min-h-screen bg-background">
    {{-- Navigation --}}
    <nav class="border-b bg-card">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2">
                {{-- Icon similar to Building2 from lucide-react --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v4a1 1 0 001 1h3m10-5v6a1 1 0 01-1 1h-3" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10h6m-6 4h6" />
                </svg>
                <span class="text-xl font-bold text-foreground">MemberHub</span>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('login') }}" class="inline-block px-4 py-2 border border-blue-500 text-blue-500 rounded hover:bg-blue-50">Login</a>
                <a href="{{ route('gov-links') }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Government Links</a>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="py-20 bg-gradient-to-br from-primary/5 via-secondary/5 to-background">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold text-foreground mb-6">
                Professional Membership Management
            </h1>
            <p class="text-xl text-muted-foreground mb-8 max-w-2xl mx-auto">
                Streamline your organization's membership operations with our comprehensive platform. 
                Manage subscriptions, events, and member profiles all in one place.
            </p>
            <div class="flex gap-4 justify-center">
                <a href="{{ route('register') }}" class="inline-block">
                    <button class="btn-lg text-lg px-6 py-3 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                        Become a Member
                    </button>
                </a>
                <a href="{{ route('member.portal') }}" class="inline-block">
                    <button class="btn-lg text-lg px-6 py-3 border border-blue-600 text-blue-600 rounded hover:bg-blue-50 transition">
                        Member Portal
                    </button>
                </a>
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section class="py-16 container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12 text-foreground">Platform Features</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="border-2 hover:border-primary transition-colors rounded p-6 flex flex-col items-center text-center">
                {{-- Users icon --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-primary mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20H4v-2a4 4 0 013-3.87" />
                    <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" fill="none" />
                </svg>
                <h3 class="text-xl font-semibold">Member Management</h3>
                <p class="mt-2 text-sm text-gray-600">
                    Comprehensive member profiles with document uploads and auto-generated ID cards
                </p>
            </div>

            <div class="border-2 hover:border-primary transition-colors rounded p-6 flex flex-col items-center text-center">
                {{-- Calendar icon --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-secondary mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 14h10M5 21h14M9 12h6" />
                </svg>
                <h3 class="text-xl font-semibold">Events & Announcements</h3>
                <p class="mt-2 text-sm text-gray-600">
                    Post and manage events with real-time commenting and member mentions
                </p>
            </div>

            <div class="border-2 hover:border-primary transition-colors rounded p-6 flex flex-col items-center text-center">
                {{-- Bell icon --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-accent mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 11-12 0 6 6 0 0112 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14v4m0 4h.01" />
                </svg>
                <h3 class="text-xl font-semibold">Smart Notifications</h3>
                <p class="mt-2 text-sm text-gray-600">
                    Automated alerts for subscription expiry and important updates
                </p>
            </div>

            <div class="border-2 hover:border-primary transition-colors rounded p-6 flex flex-col items-center text-center">
                {{-- Building2 icon --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-info mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-2 0-3.5 1.5-3.5 3.5S10 15 12 15s3.5-1.5 3.5-3.5S14 8 12 8z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2" />
                </svg>
                <h3 class="text-xl font-semibold">Subscription Plans</h3>
                <p class="mt-2 text-sm text-gray-600">
                    Flexible membership tiers with automated renewal tracking
                </p>
            </div>
        </div>
    </section>

    {{-- Government Links Section --}}
    @php
        $govAgencies = [
            ['name' => 'BIR', 'url' => 'https://www.bir.gov.ph', 'description' => 'Bureau of Internal Revenue'],
            ['name' => 'SSS', 'url' => 'https://www.sss.gov.ph', 'description' => 'Social Security System'],
            ['name' => 'PhilHealth', 'url' => 'https://www.philhealth.gov.ph', 'description' => 'Philippine Health Insurance Corporation'],
            ['name' => 'Pag-IBIG', 'url' => 'https://www.pagibigfund.gov.ph', 'description' => 'Home Development Mutual Fund'],
        ];
    @endphp

    <section class="py-16 bg-muted/30">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-4 text-foreground">
                Philippine Government Resources
            </h2>
            <p class="text-center text-muted-foreground mb-12 max-w-2xl mx-auto">
                Quick access to essential government agencies and services
            </p>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4 max-w-5xl mx-auto">
                @foreach ($govAgencies as $agency)
                <a href="{{ $agency['url'] }}" target="_blank" rel="noopener noreferrer" class="block">
                    <div class="border-2 rounded shadow-sm hover:shadow-lg hover:border-primary transition-colors p-6 flex flex-col justify-between h-full cursor-pointer group">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-lg font-semibold text-foreground">{{ $agency['name'] }}</h3>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-muted-foreground transition-transform group-hover:translate-x-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                            <p class="text-sm text-gray-600">
                                {{ $agency['description'] }}
                            </p>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="py-8 border-t bg-card">
        <div class="container mx-auto px-4 text-center text-muted-foreground">
            <p>© 2024 MemberHub. Professional Membership Management Platform.</p>
        </div>
    </footer>
</div>
@endsection
