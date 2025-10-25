<x-college-layout>
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container mx-auto mt-8 px-4">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Published Research Repository</h1>

    <!-- 🔍 Search Bar (JS Search) -->
    <div class="mb-6">
        <input 
            type="text" 
            id="searchInput" 
            placeholder="Search by Title..." 
            class="w-full md:w-1/2 px-4 py-2 border rounded-lg shadow-sm focus:ring focus:ring-blue-300 focus:outline-none"
        >
    </div>

    <!-- Research Cards -->
    <div id="researchGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($publishedResearches as $research)
            <div class="research-card relative border border-gray-300 rounded-xl shadow-md p-6 flex flex-col 
                        hover:shadow-xl transition duration-300 bg-cover bg-center" 
                 style="background-image: url('{{ asset('28328abf-c995-42c6-8aa9-26b1a2b2b86b.png') }}');">
                 
                <!-- Overlay -->
                <div class="absolute inset-0 bg-black bg-opacity-50 rounded-xl"></div>
                
                <!-- Content -->
                <div class="relative z-10">
                    <h2 class="title text-xl font-semibold mb-3 text-gray-100">
                        {{ $research->title }}
                    </h2>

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

                        $researchersText = \Illuminate\Support\Str::limit(implode(', ', $names), 60);
                    @endphp

                    <p class="text-white mb-2">
                        <strong>Researchers:</strong> {{ $researchersText }}
                    </p>

                    <p class="text-gray-100 mb-4">
                        <strong>Abstract:</strong> {{ \Illuminate\Support\Str::limit($research->abstract ?? '-', 200) }}
                    </p>

                    <p class="text-gray-400 text-sm mb-4">
                        Published: {{ $research->created_at->format('M d, Y') }}
                    </p>

                    <!-- Button wrapper -->
                    <div class="mt-auto flex justify-end">
                        <a href="{{ route('college.research.show', $research->id) }}"
                           class="p-2 bg-transparent  text-white rounded-lg hover:bg-blue-700 transition duration-200 shadow-sm flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" 
                                 stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h18m0 0l-6-6m6 6l-6 6" />
                            </svg> View More Detais
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- 🔍 Simple JS Search -->
<script>
    document.getElementById("searchInput").addEventListener("keyup", function () {
        let filter = this.value.toLowerCase();
        let cards = document.querySelectorAll("#researchGrid .research-card");

        cards.forEach(card => {
            let title = card.querySelector(".title").textContent.toLowerCase();
            if (title.includes(filter)) {
                card.style.display = "flex"; // show
            } else {
                card.style.display = "none"; // hide
            }
        });
    });
</script>
</x-college-layout>
