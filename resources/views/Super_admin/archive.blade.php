<x-super_admin-layout>
    <div class="container mx-auto mt-8 px-4">
        <h1 class="text-2xl font-bold mb-6 text-left">Archived Management Records</h1>

        <!-- Archived Users -->
        <h2 class="text-xl font-semibold mb-4">Archived Users</h2>
        <div x-data="tableManager({{ $archivedUsers }})" class="overflow-x-auto mb-12">
            <!-- Search -->
            <div class="flex justify-between items-center mb-4">
                <input type="text" x-model="search" placeholder="Search user..."
                    class="border rounded px-3 py-1 w-1/3">
            </div>

            <table class="w-full border border-gray-300 rounded-lg overflow-hidden table-auto border-collapse">
                <thead class="bg-gray-300 text-gray-700 ">
                    <tr>
                        <th class="px-4 py-2 border text-center">Name</th>
                        <th class="px-4 py-2 border text-center">Email</th>
                        <th class="px-4 py-2 border text-center">Gender</th>
                        <th class="px-4 py-2 border text-center">User Type</th>
                        <th class="px-4 py-2 bordern  text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="user in paginatedData()" :key="user.id">
                        <tr class="border-t hover:bg-gray-100 bg-white">
                            <td class="px-4 py-2  text-center" x-text="user.name"></td>
                            <td class="px-4 py-2  text-center" x-text="user.email"></td>
                            <td class="px-4 py-2  text-center" x-text="user.gender"></td>
                            <td class="px-4 py-2  text-center" x-text="user.role"></td>
                            <td class="px-4 py-2  text-center">
                           <form :action="`{{ route('super_admin.archive.restoreUser', '') }}/${user.id}`" method="POST">
    @csrf
    @method('PUT')
    <button class="bg-#f3f4f6 text-green-500 px-3 py-1 hover:bg-green-500 hover:text-white rounded">Unarchive</button>
</form>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filteredData().length === 0">
                        <td colspan="5" class="text-center py-4 text-gray-500">No archived users</td>
                    </tr>
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="flex justify-between items-center mt-4">
                <button @click="prevPage" :disabled="page === 1"
                    class="px-3 py-1 bg-gray-300 rounded disabled:opacity-50">Prev</button>
                <span>Page <span x-text="page"></span> of <span x-text="totalPages()"></span></span>
                <button @click="nextPage" :disabled="page === totalPages()"
                    class="px-3 py-1 bg-gray-300 rounded disabled:opacity-50">Next</button>
            </div>
        </div>

        <!-- Archived Research Defenses -->
    </div>

    <script>
        function tableManager(data) {
            return {
                search: '',
                page: 1,
                perPage: 5, // 5 rows per page
                data: data,

                filteredData() {
                    return this.data.filter(item =>
                        JSON.stringify(item).toLowerCase().includes(this.search.toLowerCase())
                    );
                },
                paginatedData() {
                    let start = (this.page - 1) * this.perPage;
                    return this.filteredData().slice(start, start + this.perPage);
                },
                totalPages() {
                    return Math.ceil(this.filteredData().length / this.perPage);
                },
                nextPage() {
                    if (this.page < this.totalPages()) this.page++;
                },
                prevPage() {
                    if (this.page > 1) this.page--;
                }
            }
        }
    </script>
</x-super_admin-layout>
