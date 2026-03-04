@extends('layouts.app')

@section('content')

    <h1 class="text-2xl font-bold mb-6 text-center">
        Google SERP Position Checker
    </h1>

    <form id="serp-form" class="space-y-4">
        @csrf

        {{-- Keyword --}}
        <div>
            <label class="block text-sm font-medium">Keyword</label>

            <input
                type="text"
                name="keyword"
                value="{{ old('keyword') }}"
                class="w-full border rounded-lg p-2"
                required
            >

            <div class="text-red-500 text-sm mt-1 error-keyword"></div>

            @error('keyword')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>


        {{-- Domain --}}
        <div>
            <label class="block text-sm font-medium">Domain</label>

            <input
                type="text"
                name="domain"
                placeholder="example.com"
                value="{{ old('domain') }}"
                class="w-full border rounded-lg p-2"
                required
            >

            <div class="text-red-500 text-sm mt-1 error-domain"></div>

            @error('domain')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>


        {{-- Location autocomplete --}}
        <div class="relative">

            <label class="block text-sm font-medium">Location</label>

            <input
                type="text"
                id="location-search"
                class="w-full border rounded-lg p-2"
                placeholder="Start typing location..."
                autocomplete="off"
                value="{{ old('location_name') }}"
            >

            <div class="text-red-500 text-sm mt-1 error-location_code"></div>

            <input
                type="hidden"
                name="location_code"
                id="location-code"
                value="{{ old('location_code') }}"
            >

            <input
                type="hidden"
                name="location_name"
                id="location-name"
                value="{{ old('location_name') }}"
            >

            <div
                id="location-results"
                class="absolute w-full bg-white border rounded-lg mt-1 hidden z-10 max-h-60 overflow-y-auto"
            ></div>

            @error('location_code')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

        </div>


        {{-- Language --}}
        <div>

            <label class="block text-sm font-medium">Language</label>

            <select name="language_code" class="w-full border rounded-lg p-2" required>

                @foreach($languages as $language)

                    <option
                        value="{{ $language['code'] }}"
                        {{ old('language_code', 'en') == $language['code'] ? 'selected' : '' }}
                    >
                        {{ $language['name'] }}
                    </option>

                @endforeach

            </select>

            <div class="text-red-500 text-sm mt-1 error-language_code"></div>

            @error('language_code')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

        </div>


        <button
            type="submit"
            class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700"
        >
            Search
        </button>

    </form>


    {{-- Result --}}
    <div id="result-box" class="mt-6 hidden p-4 border rounded-lg"></div>


    <script>

        const locationSearch = document.getElementById('location-search');
        const locationResults = document.getElementById('location-results');
        const locationCode = document.getElementById('location-code');
        const locationName = document.getElementById('location-name');

        const form = document.getElementById('serp-form');
        const resultBox = document.getElementById('result-box');

        let debounceTimer;


        /* --------------------------
            API helper
        -------------------------- */

        async function apiFetch(url, options = {}) {

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    ...options.headers
                },
                ...options
            });

            const data = await response.json();

            if (response.status === 422) {
                return {
                    validationErrors: data.errors
                };
            }

            if (!response.ok) {
                throw new Error(data.message || 'API error');
            }

            return data;
        }

        /* --------------------------
           Location autocomplete
        -------------------------- */

        locationSearch.addEventListener('input', function () {

            clearTimeout(debounceTimer);

            const query = this.value;

            if (query.length < 2) {
                locationResults.classList.add('hidden');
                return;
            }

            debounceTimer = setTimeout(async () => {

                try {

                    const locations = await apiFetch(`/locations?q=${encodeURIComponent(query)}`);

                    locationResults.innerHTML = '';

                    locations.forEach(location => {

                        const item = document.createElement('div');

                        item.textContent = location.name;
                        item.className = "p-2 cursor-pointer hover:bg-gray-100";

                        item.addEventListener('click', () => {

                            locationSearch.value = location.name;
                            locationCode.value = location.code;
                            locationName.value = location.name;

                            locationResults.classList.add('hidden');

                        });

                        locationResults.appendChild(item);

                    });

                    locationResults.classList.remove('hidden');

                } catch (error) {

                    console.error('Location search error:', error);

                }

            }, 300);

        });


        document.addEventListener('click', function (e) {

            if (!locationResults.contains(e.target) && e.target !== locationSearch) {
                locationResults.classList.add('hidden');
            }

        });


        /* --------------------------
           SERP check submit
        -------------------------- */

        form.addEventListener('submit', async function (e) {

            e.preventDefault();

            document.querySelectorAll('[class^="error-"]').forEach(el => {
                el.innerHTML = '';
            });

            if (!locationCode.value) {
                alert('Please select a location from the list');
                return;

            }

            resultBox.classList.remove('hidden');
            resultBox.className = "mt-6 p-4 border rounded-lg bg-gray-50 border-gray-200";
            resultBox.innerHTML = "Checking position...";

            const formData = new FormData(form);

            try {

                const data = await apiFetch('/check', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value
                    },
                    body: formData
                });

                if (data.validationErrors) {

                    Object.entries(data.validationErrors).forEach(([field, messages]) => {

                        const errorBox = document.querySelector(`.error-${field}`);

                        if (errorBox) {
                            errorBox.innerHTML = messages[0];
                        }

                    });

                    resultBox.classList.add('hidden');
                    return;
                }

                if (data.found) {

                    resultBox.className = "mt-6 p-4 border rounded-lg bg-green-50 border-green-300";

                    resultBox.innerHTML = `
                        <p class="text-green-700 font-semibold mb-2">
                            ✅ Domain found at position ${data.rank}
                        </p>

                        ${data.title ? `
                            <p class="text-gray-800 font-medium">
                                ${data.title}
                            </p>
                        ` : ''}

                        ${data.url ? `
                            <a
                                href="${data.url}"
                                target="_blank"
                                class="text-blue-600 underline break-all"
                            >
                                ${data.url}
                            </a>
                        ` : ''}
                    `;

                } else {

                    resultBox.className = "mt-6 p-4 border rounded-lg bg-red-50 border-red-300";

                    resultBox.innerHTML =
                        `<p class="text-red-700 font-semibold">
                            Domain not found
                        </p>`;
                }

            } catch (error) {

                resultBox.className = "mt-6 p-4 border rounded-lg bg-red-50 border-red-300";
                resultBox.innerHTML = "Something went wrong. Please try again.";

                console.error(error);

            }

        });

    </script>

@endsection
