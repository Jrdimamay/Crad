<x-super_admin-layout>
    <div class="container mx-auto mt-8 px-4">
        <!-- Back Button -->
        <a href="{{ url()->previous() }}" 
           class="text-blue-600 underline mb-4 inline-block">← Back</a>

        <!-- Research Details Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <!-- Title -->
            <h1 class="text-3xl font-bold mb-4">{{ $research->title }}</h1>

            <!-- Researchers -->
            @php
                $raw = $research->researchers;
                if (!is_array($raw)) {
                    $decoded = json_decode($raw ?? '[]', true);
                    $raw = is_array($decoded) ? $decoded : [];
                }

                $names = array_map(function ($r) {
                    if (strpos($r, ' - ') !== false) {
                        $r = explode(' - ', $r, 2)[1];
                    }
                    $r = preg_replace('/[^A-Za-z\s]/', '', $r);
                    $r = preg_replace('/\s+/', ' ', $r);
                    return trim($r);
                }, $raw);
            @endphp

            <p class="text-gray-700 mb-2">
                <strong>Researchers:</strong> {{ implode(', ', $names) }}
            </p>

            <!-- Abstract -->
            <p class="text-gray-600 mb-4">
                <strong>Abstract:</strong> {{ $research->abstract ?? '-' }}
            </p>

        @if($research->pdf_path)
    <iframe src="{{ asset('storage/' . $research->pdf_path) }}" width="100%" height="600px"></iframe>
@endif


@if($research->dataset_path)
    <a href="{{ asset('storage/'.$research->dataset_path) }}" target="_blank">Download Dataset</a>
@endif

            <!-- Published Date -->
            <p class="text-gray-500 text-sm mt-2">
                Published: {{ $research->created_at->format('M d, Y') }}
            </p>
        </div>
    </div>
</x-super_admin-layout>
