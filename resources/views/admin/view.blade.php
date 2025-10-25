<x-admin-layout>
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

            @if($research->pdf_path)
                <p class="mb-2">
                    <a href="{{ asset('storage/'.$research->pdf_path) }}" target="_blank" 
                       class="text-blue-600 underline">
                        PDF: {{ basename($research->pdf_path) }}
                    </a>
                </p>
            @endif

            @if($research->dataset_path)
                <p class="mb-2">
                    <a href="{{ asset('storage/'.$research->dataset_path) }}" target="_blank" 
                       class="text-blue-600 underline">
                        Dataset: {{ basename($research->dataset_path) }}
                    </a>
                </p>
            @endif

            <p class="text-gray-500 text-sm mt-2">
                Published: {{ $research->created_at->format('M d, Y') }}
            </p>
        </div>
    </div>
</x-admin-layout>