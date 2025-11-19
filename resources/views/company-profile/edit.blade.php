@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 font-sans px-6 py-12 max-w-5xl mx-auto">

    <h1 class="text-3xl font-bold mb-10 text-center">Edit Company Profile</h1>

    <form method="POST" action="{{ route('company-profile.update') }}" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <!-- Logo Upload -->
        <div>
            <label class="block font-semibold mb-2" for="logo">Company Logo</label>
            <input type="file" name="logo" id="logo" accept="image/*" class="block w-full text-sm text-gray-600 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0
                file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
            @if($companyProfile->logo ?? false)
                <img src="{{ asset('storage/'.$companyProfile->logo) }}" alt="Current Logo" class="mt-2 h-24 object-contain">
            @endif
        </div>

        <!-- Vision -->
        <div>
            <label class="block font-bold mb-2" for="vision">VISION</label>
            <textarea name="vision" id="vision" rows="4" class="w-full rounded border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 p-3 resize-y">{{ old('vision', $companyProfile->vision ?? '') }}</textarea>
        </div>

        <!-- Mission -->
        <div>
            <label class="block font-bold mb-2" for="mission">MISSION</label>
            <textarea name="mission" id="mission" rows="4" class="w-full rounded border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 p-3 resize-y">{{ old('mission', $companyProfile->mission ?? '') }}</textarea>
        </div>

        <!-- Core Values -->
        <div>
            <label class="block font-bold mb-2" for="core_values">CORE VALUES</label>
            <textarea name="core_values" id="core_values" rows="6" class="w-full rounded border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 p-3 resize-y" placeholder="List each core value, separated by new lines or bullet points">{{ old('core_values', $companyProfile->core_values ?? '') }}</textarea>
            <p class="text-sm text-gray-500 mt-1">You can separate each core value by a new line or bullet point.</p>
        </div>

        <!-- History -->
        <div>
            <label class="block font-bold mb-2" for="history_text">OUR HISTORY</label>
            <textarea name="history_text" id="history_text" rows="6" class="w-full rounded border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 p-3 resize-y">{{ old('history_text', $companyProfile->history_text ?? '') }}</textarea>
        </div>

        <!-- History Image Upload -->
        <div>
            <label class="block font-semibold mb-2" for="history_image">History Image</label>
            <input type="file" name="history_image" id="history_image" accept="image/*" class="block w-full text-sm text-gray-600 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0
                file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
            @if($companyProfile->history_image ?? false)
                <img src="{{ asset('storage/'.$companyProfile->history_image) }}" alt="History Image" class="mt-2 w-48 rounded shadow object-cover">
            @endif
        </div>

        <!-- Activities - Just upload areas for each -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach(['community_outreach', 'tci_government_relations', 'philippine_embassy_outreach', 'awards_recognition'] as $activity)
            <div>
                <label class="block font-semibold mb-2" for="{{ $activity }}">{{ ucwords(str_replace('_', ' ', $activity)) }}</label>
                <input type="file" name="{{ $activity }}" id="{{ $activity }}" accept="image/*" class="block w-full text-sm text-gray-600 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0
                    file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                @if(!empty($companyProfile->$activity))
                    <img src="{{ asset('storage/'.$companyProfile->$activity) }}" alt="{{ $activity }}" class="mt-2 rounded shadow object-cover w-full max-h-40 object-contain" />
                @endif
            </div>
            @endforeach
        </div>

        <div class="pt-6">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded shadow">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
