<x-coordinator-layout>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div 
        x-data="senior_highUserManager()" 
        @keydown.escape.window="openViewModal = false"
        class="container mx-auto mt-8 px-4"
    >
        <!-- Page Title -->
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Senior High Management</h1>

        <!-- Top Actions -->
        <div class="flex flex-col md:flex-row text-black mb-2 gap-3">
            <!-- Left: Search + Filters -->
            <div class="flex flex-wrap gap-3 items-center w-full ">
                <!-- Search -->
                <input type="text" placeholder="Search users..." 
                       x-model="search"
                       class="border rounded-lg px-4 py-2 w-52">

                <!-- Gender Filter -->
                <select x-model="filters.gender" class="border border-blue-500 bg-white rounded-lg">
                    <option value="">Genders</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>

                <!-- Sort Name -->
                <select x-model="filters.sortName" class="border border-blue-500 bg-white rounded-lg">
                    <option value="">Name</option>
                    <option value="asc">A → Z</option>
                    <option value="desc">Z → A</option>
                </select>
            </div>
        </div>

        <!-- Users Table -->
        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="min-w-full table-auto border-collapse">
                <thead class="bg-gray-200 text-gray-700">
                    <tr>
                        <th class="px-4 py-2 border">Student No</th>
                        <th class="px-4 py-2 border">Name</th>
                        <th class="px-4 py-2 border">Gender</th>
                        <th class="px-4 py-2 border">Year</th>
                        <th class="px-4 py-2 border">Email</th>
                        <th class="px-4 py-2 border">Role</th>
                        <th class="px-4 py-2 border text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="user in paginatedUsers" :key="user.id">
                        <tr class="border-t hover:bg-gray-100">
                            <td class="px-4 py-2" x-text="user.num"></td>
                            <td class="px-4 py-2" x-text="user.name + ' ' + (user.middle_name || '') + ' ' + user.last_name"></td>
                            <td class="px-4 py-2" x-text="user.gender"></td>
                            <td class="px-4 py-2" x-text="user.year"></td>
                            <td class="px-4 py-2" x-text="user.email"></td>
                            <td class="px-4 py-2" x-text="user.role"></td>
                            <td class="px-4 py-2 flex justify-center gap-2">
                                <!-- View -->
                                <button @click="viewUser(user)" class="px-1 py-1 bg-transparent text-black rounded hover:text-green-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-6 w-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="paginatedUsers.length === 0">
                        <td colspan="7" class="text-center py-4 text-gray-500">No Senior High users found.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="flex justify-between items-center mt-4">
            <button @click="prevPage" :disabled="currentPage === 1"
                    class="flex items-center gap-2 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg disabled:opacity-50">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" class="h-6 w-6">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 19l-7-7 7-7" />
                </svg>
                Previous
            </button>

            <span class="text-gray-700">Page <span x-text="currentPage"></span> of <span x-text="totalPages"></span></span>

            <button @click="nextPage" :disabled="currentPage === totalPages"
                    class="flex items-center gap-2 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg disabled:opacity-50">
                <span>Next</span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" class="h-5 w-5">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>

        <!-- ================= VIEW MODAL ================= -->
        <div x-show="openViewModal" x-cloak class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50" x-transition>
            <div class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6 relative pt-6">
                <button @click="openViewModal = false" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">✖</button>
                <h2 class="text-xl font-bold text-green-600 mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zM6 20v-2c0-2.21 3.58-4 6-4s6 1.79 6 4v2H6z" />
                    </svg> Student Information
                </h2>
                <div class="grid grid-cols-2 gap-4 text-gray-700">
                    <p><strong>Student Number:</strong> <span x-text="form.num"></span></p>
                    <p><strong>Gender:</strong> <span x-text="form.gender"></span></p>
                    <p><strong>Last Name:</strong> <span x-text="form.last_name"></span></p>
                    <p><strong>Year Level:</strong> <span x-text="form.year"></span></p>
                    <p><strong>First Name:</strong> <span x-text="form.name"></span></p>
                    <p><strong>Role:</strong> <span x-text="form.role"></span></p>
                    <p><strong>Middle Name:</strong> <span x-text="form.middle_name"></span></p>
                    <p><strong>Email:</strong> <span x-text="form.email"></span></p>
                </div>
            </div>
        </div>
    </div>

    <script>
    function senior_highUserManager() {
        return {
            users: @json($users),
            search: '',
            filters: { gender: '', sortName: '' },
            openViewModal: false,
            form: {},

            currentPage: 1,
            perPage: 6,

            get filteredUsers() {
                let data = this.users.slice();
                const s = this.search.toLowerCase();

                if (this.search) {
                    data = data.filter(u =>
                        ((u.name + ' ' + (u.middle_name || '') + ' ' + (u.last_name || '')).toLowerCase().includes(s) ||
                         u.email.toLowerCase().includes(s) ||
                         (u.num ?? '').toLowerCase().includes(s))
                    );
                }

                if (this.filters.gender) data = data.filter(u => u.gender === this.filters.gender);
                if (this.filters.sortName === 'asc') data = data.sort((a,b) => a.name.localeCompare(b.name));
                if (this.filters.sortName === 'desc') data = data.sort((a,b) => b.name.localeCompare(a.name));

                return data;
            },

            get totalPages() { return Math.ceil(this.filteredUsers.length / this.perPage) || 1; },
            get paginatedUsers() { 
                const start = (this.currentPage-1) * this.perPage;
                return this.filteredUsers.slice(start, start + this.perPage);
            },

            prevPage() { if(this.currentPage > 1) this.currentPage--; },
            nextPage() { if(this.currentPage < this.totalPages) this.currentPage++; },

            viewUser(user) { this.form = {...user}; this.openViewModal = true; }
        }
    }
    </script>
</x-coordinator-layout>
