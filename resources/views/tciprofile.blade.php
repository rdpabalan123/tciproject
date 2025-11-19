@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-12 text-center font-serif bg-white dark:bg-gray-900 rounded shadow-lg">
    <h1 class="text-5xl font-extrabold mb-12 tracking-wide">Company Profile</h1>

    @if($companyProfile)
        {{-- Logo --}}
        @if($companyProfile->logo)
            <img src="{{ asset('storage/' . $companyProfile->logo) }}" alt="Company Logo" class="mx-auto mb-10 object-contain h-32">
        @endif

        {{-- Vision --}}
        <section class="mb-12">
            <h2 class="text-3xl font-bold uppercase mb-1 tracking-wide">Vision</h2>
            <hr class="border-blue-600 w-20 mx-auto mb-6" />
            <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line text-lg leading-relaxed">{{ $companyProfile->vision }}</p>
        </section>

        {{-- Mission --}}
        <section class="mb-12">
            <h2 class="text-3xl font-bold uppercase mb-1 tracking-wide">Mission</h2>
            <hr class="border-blue-600 w-20 mx-auto mb-6" />
            <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line text-lg leading-relaxed">{{ $companyProfile->mission }}</p>
        </section>

        {{-- Core Values --}}
        <section class="mb-12">
            <h2 class="text-3xl font-bold uppercase mb-1 tracking-wide">Core Values</h2>
            <hr class="border-blue-600 w-20 mx-auto mb-6" />
            <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line text-lg leading-relaxed">{{ $companyProfile->core_values }}</p>
        </section>

        {{-- History --}}
        <section class="mb-12">
            <h2 class="text-3xl font-bold uppercase mb-1 tracking-wide">Our History</h2>
            <hr class="border-blue-600 w-20 mx-auto mb-6" />
            <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line text-lg leading-relaxed">{{ $companyProfile->history_text }}</p>
            @if($companyProfile->history_image)
                <img src="{{ asset('storage/' . $companyProfile->history_image) }}" alt="History Image" class="mx-auto mt-6 rounded shadow-lg max-w-full h-72 object-contain">
            @endif
        </section>

        {{-- Activities --}}
        @php
            // Assume these fields contain JSON encoded arrays of image paths for multiple images
            // You might need to update your DB & controller accordingly for multi-images support
            $activities = [
                'community_outreach' => 'Community Outreach',
                'tci_government_relations' => 'TCI Government Relations',
                'philippine_embassy_outreach' => 'Philippine Embassy Outreach',
                'awards_recognition' => 'Awards and Recognition'
            ];
        @endphp

        @foreach($activities as $field => $label)
            @if(!empty($companyProfile->$field))
                @php
                    // Decode JSON array or fallback to single string as array
                    $images = json_decode($companyProfile->$field, true) ?: [$companyProfile->$field];
                @endphp
                <section class="mb-16">
                    <h2 class="text-3xl font-bold uppercase mb-1 tracking-wide">{{ $label }}</h2>
                    <hr class="border-blue-600 w-20 mx-auto mb-8" />
                    <div class="flex flex-wrap justify-center gap-8">
                        @foreach($images as $img)
                            <img src="{{ asset('storage/' . $img) }}" alt="{{ $label }}" class="rounded shadow-lg max-w-lg max-h-96 object-contain">
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach

    @else
        <p class="text-gray-700 dark:text-gray-300 text-xl">No company profile data found. Please update the profile first.</p>
    @endif
</div>
@endsection
