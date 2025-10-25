<x-super_admin-layout>
<meta name="csrf-token" content="{{ csrf_token() }}">

<div x-data="collegeClearanceManager()" class="container mx-auto mt-8 px-4">
    <h1 class="text-3xl font-bold mb-4">College Research Clearance</h1>

    <!-- Search -->
    <input type="text" x-model="search" placeholder="Search students..."
           class="border rounded px-4 py-2 mb-4 w-full md:w-1/3">

    <!-- Students Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full table-auto border-collapse">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 border">Student No</th>
                    <th class="px-4 py-2 border">Full Name</th>
                    <th class="px-4 py-2 border">Program</th>
                    <th class="px-4 py-2 border">Section</th>
                    <th class="px-4 py-2 border">Gender</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="user in paginatedUsers" :key="user.id">
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2 text-center" x-text="user.num"></td>
                        <td class="px-4 py-2 text-center"
                            x-text="user.name + ' ' + (user.middle_name || '') + ' ' + user.last_name"></td>
                             <td class="px-4 py-2 text-center" x-text="user.year"></td>
                              <td class="px-4 py-2 text-center" x-text="user.section"></td>
                        <td class="px-4 py-2 text-center" x-text="user.gender"></td>
                        <td class="px-4 py-2 flex justify-center">
                            <button @click="selectStudent(user)"
                                    :disabled="isSelected(user)"
                                    :class="isSelected(user) ? 'px-3 py-1 bg-gray-400 text-white rounded cursor-not-allowed' :
                                     'px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition'">
                                Add
                            </button>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="flex justify-between items-center p-3 border-t bg-gray-50">
            <button @click="prevPage" :disabled="currentPage === 1"
                    :class="currentPage === 1 ? 'px-3 py-1 rounded bg-gray-200 text-gray-500 cursor-not-allowed' : 'px-3 py-1 rounded bg-gray-300 hover:bg-gray-400'">
                Previous
            </button>
            <span>Page <span x-text="currentPage"></span> of <span x-text="totalPages"></span></span>
            <button @click="nextPage" :disabled="currentPage === totalPages"
                    :class="currentPage === totalPages ? 'px-3 py-1 rounded bg-gray-200 text-gray-500 cursor-not-allowed' : 'px-3 py-1 rounded bg-gray-300 hover:bg-gray-400'">
                Next
            </button>
        </div>
    </div>

    <!-- Create / Update Defense Form -->
    <div class="bg-gray-100 p-6 shadow rounded-lg mt-6">
        <h2 class="text-2xl font-bold mb-4 text-green-700" x-text="editing ? 'Edit Defense' : 'Create Defense'"></h2>
        <form @submit.prevent="submitForm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="text" x-model="research_title" placeholder="Research Title" class="border rounded px-3 py-2">
                <input type="text" x-model="member1" placeholder="Member 1" readonly class="border rounded px-3 py-2">
                <input type="text" x-model="member2" placeholder="Member 2" readonly class="border rounded px-3 py-2">
                <input type="text" x-model="member3" placeholder="Member 3" readonly class="border rounded px-3 py-2">
                <input type="text" x-model="member4" placeholder="Member 4" readonly class="border rounded px-3 py-2">
                <input type="text" x-model="member5" placeholder="Member 5" readonly class="border rounded px-3 py-2">
                <input type="text" x-model="group_number" placeholder="Group Number" class="border rounded px-3 py-2">
                <input type="text" x-model="program" placeholder="Program" class="border rounded px-3 py-2">
                <select x-model="phase" class="border rounded px-3 py-2">
                    <option value="">Select Phase</option>
                    <option value="Oral Defense">Oral Defense</option>
                    <option value="Final Defense">Final Defense</option>
                    <option value="Redefense">Redefense</option>
                </select>
                <input type="date" x-model="defense_date" class="border rounded px-3 py-2">
                <select x-model="status" class="border rounded px-3 py-2">
                    <option value="">Select Status</option>
                    <option value="Pending">Pending</option>
                    <option value="Approved">Approved</option>
                    <option value="Completed">Completed</option>
                </select>
                <input type="text" x-model="coordinator" placeholder="Coordinator" class="border rounded px-3 py-2">
                <select x-model="year" class="border rounded px-3 py-2" readonly>
                    <option value="College">College</option>
                </select>
            </div>

            <div class="mt-4 flex justify-end gap-2">
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
                    <span x-text="editing ? 'Update Defense' : 'Save Defense'"></span>
                </button>
                <button type="button" @click="clearAllFields()" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function collegeClearanceManager() {
    return {
        users: @json($users),
        search: '',
        currentPage: 1,
        perPage: 5,

        // Form Fields
        research_title: '',
        member1: '',
        member2: '',
        member3: '',
        member4: '',
        member5: '',
        group_number: '',
        program: '',
        phase: '',
        defense_date: '',
        status: 'Pending',
        coordinator: '',
        year: 'College',
        editing: false,
        editId: null,

        get filteredUsers() {
            if (!this.search) return this.users;
            return this.users.filter(u =>
                (u.name + ' ' + (u.middle_name || '') + ' ' + u.last_name).toLowerCase().includes(this.search.toLowerCase()) ||
                u.num.toLowerCase().includes(this.search.toLowerCase())
            );
        },

        get totalPages() {
            return Math.ceil(this.filteredUsers.length / this.perPage) || 1;
        },
        get paginatedUsers() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.filteredUsers.slice(start, start + this.perPage);
        },
        nextPage() { if (this.currentPage < this.totalPages) this.currentPage++; },
        prevPage() { if (this.currentPage > 1) this.currentPage--; },

        // Updated selectStudent
        selectStudent(user) {
            const fullName = `${user.num} - ${user.name} ${user.middle_name || ''} ${user.last_name}`;
            if (!this.member1) this.member1 = fullName;
            else if (!this.member2) this.member2 = fullName;
            else if (!this.member3) this.member3 = fullName;
            else if (!this.member4) this.member4 = fullName;
            else if (!this.member5) this.member5 = fullName;
            else alert("Maximum of 5 members reached!");
        },

        // Updated isSelected
        isSelected(user) {
            const fullName = `${user.num} - ${user.name} ${user.middle_name || ''} ${user.last_name}`;
            return [this.member1, this.member2, this.member3, this.member4, this.member5].includes(fullName);
        },

        clearAllFields() {
            ['research_title','member1','member2','member3','member4','member5','group_number','program','phase','defense_date','status','coordinator','year'].forEach(f => this[f]='');
            this.editing = false;
            this.editId = null;
        },

        async submitForm() {
            try {
                const payload = {
                    research_title: this.research_title,
                    member1: this.member1,
                    member2: this.member2,
                    member3: this.member3,
                    member4: this.member4,
                    member5: this.member5,
                    group_number: this.group_number,
                    program: this.program,
                    phase: this.phase,
                    defense_date: this.defense_date,
                    status: this.status,
                    coordinator: this.coordinator,
                    year: this.year,
                };

                const url = this.editing
                    ? `/super_admin/collegeclearance/${this.editId}`
                    : "{{ route('super_admin.collegeclearance.store') }}";

                const method = this.editing ? 'PUT' : 'POST';

                const res = await fetch(url, {
                    method: method,
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(payload)
                });

                const data = await res.json();

                if (!res.ok) {
                    const errorMsg = data.errors
                        ? Object.values(data.errors).flat().join("\n")
                        : data.message || "Validation error";
                    alert(errorMsg);
                    return;
                }

                alert(data.message);
                this.clearAllFields();

            } catch (err) {
                console.error(err);
                alert("Server connection error.");
            }
        }
    }
}
</script>
</x-super_admin-layout>
