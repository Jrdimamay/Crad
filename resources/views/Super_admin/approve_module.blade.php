<x-super_admin-layout>
<meta name="csrf-token" content="{{ csrf_token() }}">

<div x-data="publishResearch()" class="container mx-auto mt-8 px-4">
    <h1 class="text-3xl font-bold mb-4">Publish Research</h1>

    <!-- Approved Defenses Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow mb-6">
        <table class="min-w-full table-auto border-collapse">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 border">Research Title</th>
                    <th class="px-4 py-2 border">Members</th>
                    <th class="px-4 py-2 border">Status</th>
                    <th class="px-4 py-2 border">Group Number</th>
                    <th class="px-4 py-2 border">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($approvedDefenses as $defense)
                    @php
                        $members = array_filter([
                            $defense->member1,
                            $defense->member2,
                            $defense->member3,
                            $defense->member4,
                            $defense->member5
                        ]);

                        $alreadyPublished = \App\Models\PublishedResearch::where('title', $defense->research_title)->exists();

                        $defenseData = [
                            'title' => $defense->research_title,
                            'researchers' => $members,
                            'abstract' => $defense->abstract ?? '',
                            'defense_id' => $defense->id
                        ];
                    @endphp
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $defense->research_title }}</td>
                        <td class="px-4 py-2">{{ implode(', ', $members) }}</td>
                        <td class="px-4 py-2">{{ $defense->status }}</td>
                        <td class="px-4 py-2">{{ $defense->group_number ?? '-' }}</td>
                        <td class="px-4 py-2">
                            @if($alreadyPublished)
                                <span class="px-3 py-1 bg-gray-400 text-white rounded">Already Published</span>
                            @else
                                <button
                                    @click.prevent='addToPublish(@json($defenseData))'
                                    class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700"
                                >
                                    Add to Publish
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500">No approved defenses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Publish Form -->
    <div class="bg-gray-100 p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4">Create Publish Research</h2>
        <form @submit.prevent="submitForm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="hidden" x-model="defense_id">
                <input type="text" x-model="title" placeholder="Research Title" class="border rounded px-3 py-2" readonly>
                <input type="text" x-model="membersText" placeholder="Members" class="border rounded px-3 py-2" readonly>
                <textarea x-model="abstract" placeholder="Abstract (optional)" class="border rounded px-3 py-2 col-span-2"></textarea>
                <input type="file" x-ref="pdf" accept="application/pdf" class="border rounded px-3 py-2 w-full">    
                <input type="file" x-ref="dataset" class="border rounded px-3 py-2">
            </div>

            <div class="mt-4 flex justify-end gap-2">
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    Publish
                </button>
                <button type="button" @click="resetForm()"
                        class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function publishResearch() {
    return {
        title: '',
        members: [],
        membersText: '',
        abstract: '',
        defense_id: null,

        addToPublish(defense) {
            this.defense_id = defense.defense_id || null;
            this.title = defense.title || '';
            this.members = defense.researchers || [];
            this.membersText = (this.members.length > 0) ? this.members.join(', ') : '';
            this.abstract = defense.abstract || '';
        },

        resetForm() {
            this.defense_id = null;
            this.title = '';
            this.members = [];
            this.membersText = '';
            this.abstract = '';
            if(this.$refs.pdf) this.$refs.pdf.value = '';
            if(this.$refs.dataset) this.$refs.dataset.value = '';
        },

        async submitForm() {
            if(!this.title || this.members.length === 0 || !this.defense_id){
                alert('Please select a research defense to publish.');
                return;
            }

            let formData = new FormData();
            formData.append('title', this.title);
            formData.append('abstract', this.abstract);
            formData.append('defense_id', this.defense_id);
            this.members.forEach((r, i) => {
                formData.append(`researchers[${i}]`, r);
            });
            if(this.$refs.pdf && this.$refs.pdf.files[0]) formData.append('pdf_file', this.$refs.pdf.files[0]);
            if(this.$refs.dataset && this.$refs.dataset.files[0]) formData.append('dataset_file', this.$refs.dataset.files[0]);

            try {
                const res = await fetch("{{ route('super_admin.approve_module.store') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData,
                    credentials: 'same-origin'
                });

                const data = await res.json();

                if(res.ok){
                    alert(data.message);
                    this.resetForm();
                } else {
                    console.error(data);
                    alert(data.message || 'Failed to publish');
                }
            } catch(err){
                console.error(err);
                alert('Server error');
            }
        }
    }
}
</script>
</x-super_admin-layout>
