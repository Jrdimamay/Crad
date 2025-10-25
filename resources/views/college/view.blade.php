<x-college-layout>
    <div class="container mx-auto mt-8 px-4">
        <a href="{{ url()->previous() }}" 
           class="text-blue-600 underline mb-4 inline-block">← Back</a>

        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-3xl font-bold mb-4">{{ $research->title }}</h1>

            <p class="text-gray-700 mb-2">
                <strong>Researchers:</strong>
                {{ implode(', ', $research->researchers) }}
            </p>

            <p class="text-gray-600 mb-4">
                <strong>Abstract:</strong> {{ $research->abstract ?? '-' }}
            </p>

            <p class="text-gray-500 text-sm mt-2">
                Published: {{ $research->created_at->format('M d, Y') }}
            </p>
        </div>
    </div>
</x-college-layout>