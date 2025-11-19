@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
  <div class="max-w-lg w-full space-y-8 bg-white p-10 rounded-lg shadow-lg">
    <div>
      <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">Create Your Account</h2>
      <p class="mt-2 text-center text-sm text-gray-600">
        Please fill in your details to register
      </p>
    </div>

    @if ($errors->any())
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <ul class="list-disc list-inside">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('member.register') }}" method="POST" class="mt-8 space-y-6">
      @csrf

      <!-- Fixed Fields -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div>
          <label for="first_name" class="block text-sm font-medium text-gray-700">First Name</label>
          <input id="first_name" name="first_name" type="text" autocomplete="given-name" required
            value="{{ old('first_name') }}"
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
          >
        </div>

        <div>
          <label for="last_name" class="block text-sm font-medium text-gray-700">Last Name</label>
          <input id="last_name" name="last_name" type="text" autocomplete="family-name" required
            value="{{ old('last_name') }}"
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
          >
        </div>
      </div>

      <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
        <input id="email" name="email" type="email" autocomplete="email" required
          value="{{ old('email') }}"
          class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
        >
      </div>

      <div>
        <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
        <input id="phone" name="phone" type="tel" autocomplete="tel"
          value="{{ old('phone') }}"
          class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
        >
      </div>

      <!-- Dynamic Custom Fields Section -->
      <fieldset>
        <legend class="text-lg font-medium text-gray-900 mb-4">Additional Information</legend>

        <div id="custom-fields-container" class="space-y-4">
          <!-- Example of a custom field -->
          <div class="flex items-center space-x-3">
            <input type="text" name="registration_data[hobbies]" id="hobbies" placeholder="Hobbies"
              value="{{ old('registration_data.hobbies') }}"
              class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
            >
          </div>

          <div class="flex items-center space-x-3">
            <input type="text" name="registration_data[address]" id="address" placeholder="Address"
              value="{{ old('registration_data.address') }}"
              class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
            >
          </div>

          <div class="flex items-center space-x-3">
            <input type="text" name="registration_data[preferences]" id="preferences" placeholder="Preferences"
              value="{{ old('registration_data.preferences') }}"
              class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
            >
          </div>
        </div>

        <!-- You can add a JS button here to add more dynamic fields if you want -->
      </fieldset>

      <div>
        <button type="submit"
          class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-semibold rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
        >
          Register
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
