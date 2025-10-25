<x-super_admin-layout>
    <div x-data="defenseManager()" 
        @keydown.escape.window="showCreate = false; openViewModal = false; openEditModal = false"
        class="container mx-auto mt-8 px-4">

        <!-- Page Title -->
        <h1 class="text-3xl font-bold mb-6 text-gray-800">College Research Defense Appointment Records</h1>

        <!-- Top Actions -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <!-- Search -->
            <input type="text" placeholder="Search appointments..." x-model="search"
                class="border rounded-lg px-4 py-2 w-full md:w-1/3">
        </div>

        <!-- Notification -->
        <div x-show="notification.show" x-text="notification.message"
            x-transition
            class="fixed top-5 right-5 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg"
            x-cloak></div>

        <!-- ================= MAIN TABLE ================= -->
        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="min-w-full table-auto border-collapse">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-2 border">Group #</th>
                        <th class="px-4 py-2 border">Research Title</th>
                        <th class="px-4 py-2 border">Program</th>
                        <th class="px-4 py-2 border">Year</th>
                        <th class="px-4 py-2 border">Date</th>
                        <th class="px-4 py-2 border">Status</th>
                        <th class="px-4 py-2 border text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="defense in paginatedAppointments" :key="defense.id">
                        <tr class="border-t">
                            <td class="px-4 py-2" x-text="defense.group_number ?? '-'"></td>
                            <td class="px-4 py-2" x-text="defense.research_title"></td>
                            <td class="px-4 py-2" x-text="defense.program"></td>
                            <td class="px-4 py-2" x-text="defense.year"></td>
                            <td class="px-4 py-2" x-text="formatDate(defense.defense_date)"></td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 rounded text-white" 
                                    :class="defense.status==='Pending'?'bg-yellow-400':defense.status==='Approved'?'bg-green-500':'bg-gray-400'"
                                    x-text="defense.status"></span>
                            </td>
                            <td class="px-4 py-2 flex justify-center gap-2">
                                <button @click="viewDefense(defense)"
                                        class="px-2 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">View</button>
                                <button @click="editDefense(defense)"
                                        class="px-2 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">Edit</button>
                                <button @click="archiveDefense(defense)"
                                        class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700">Archive</button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="paginatedAppointments.length===0">
                        <td colspan="7" class="text-center py-4 text-gray-500">No defense appointments found.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="flex justify-between items-center mt-4">
            <button @click="prevPage" :disabled="currentPage===1"
                class="flex items-center gap-2 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg disabled:opacity-50">
                Previous
            </button>
            <span class="text-gray-700">Page <span x-text="currentPage"></span> of <span x-text="totalPages"></span></span>
            <button @click="nextPage" :disabled="currentPage===totalPages"
                class="flex items-center gap-2 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg disabled:opacity-50">
                Next
            </button>
        </div>

        <!-- ================= APPROVED APPOINTMENTS ================= -->
        <h2 class="text-2xl font-bold mt-10 mb-4 text-green-700">Approved Defense Appointments</h2>
        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="min-w-full table-auto border-collapse">
                <thead class="bg-green-100 text-green-700">
                    <tr>
                        <th class="px-4 py-2 border">Research Title</th>
                        <th class="px-4 py-2 border">Program</th>
                        <th class="px-4 py-2 border">Year</th>
                        <th class="px-4 py-2 border">Date</th>
                        <th class="px-4 py-2 border">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="defense in paginatedApprovedAppointments" :key="defense.id">
                        <tr class="border-t">
                            <td class="px-4 py-2" x-text="defense.research_title"></td>
                            <td class="px-4 py-2" x-text="defense.program"></td>
                            <td class="px-4 py-2" x-text="defense.year"></td>
                            <td class="px-4 py-2" x-text="formatDate(defense.defense_date)"></td>
                            <td class="px-4 py-2 text-green-600 font-semibold" x-text="defense.status ?? '-'"></td>
                        </tr>
                    </template>
                    <tr x-show="paginatedApprovedAppointments.length===0">
                        <td colspan="5" class="text-center py-4 text-gray-500">No approved appointments found.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination for Approved -->
        <div class="flex justify-between items-center mt-4">
            <button @click="prevApprovedPage" :disabled="approvedCurrentPage===1"
                class="flex items-center gap-2 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg disabled:opacity-50">
                Previous
            </button>
            <span class="text-gray-700">Page <span x-text="approvedCurrentPage"></span> of <span x-text="approvedTotalPages"></span></span>
            <button @click="nextApprovedPage" :disabled="approvedCurrentPage===approvedTotalPages"
                class="flex items-center gap-2 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg disabled:opacity-50">
                Next
            </button>
        </div>

        <!-- ================= VIEW & EDIT MODALS (unchanged) ================= -->
        <!-- [Keep your view and edit modals here — unchanged from your version above] -->

    </div>

    <!-- ================= Alpine.js Script ================= -->
    <script>
    function defenseManager() {
        return {
            defenses: @json($defenses),
            search: '',
            showCreate: false,
            openViewModal: false,
            openEditModal: false,
            notification: { show:false, message:'' },
            form: {},

            // main pagination
            currentPage:1,
            perPage:5,

            // approved pagination
            approvedCurrentPage:1,
            approvedPerPage:5,

            get filteredAppointments() {
                let results = this.defenses.filter(d => d.year === 'College' && d.status !== 'Approved');
                if (this.search) {
                    results = results.filter(d =>
                        (d.research_title + ' ' + (d.group_number ?? '')).toLowerCase().includes(this.search.toLowerCase())
                    );
                }
                return results;
            },

            get approvedAppointments() {
                return this.defenses.filter(d => d.status === 'Approved' && d.year === 'College');
            },

            get totalPages() { return Math.ceil(this.filteredAppointments.length / this.perPage); },
            get paginatedAppointments() {
                const start = (this.currentPage-1)*this.perPage;
                return this.filteredAppointments.slice(start, start+this.perPage);
            },

            // Approved pagination
            get approvedTotalPages() { return Math.ceil(this.approvedAppointments.length / this.approvedPerPage); },
            get paginatedApprovedAppointments() {
                const start = (this.approvedCurrentPage-1)*this.approvedPerPage;
                return this.approvedAppointments.slice(start, start+this.approvedPerPage);
            },

            // Pagination methods
            nextPage(){ if(this.currentPage<this.totalPages) this.currentPage++; },
            prevPage(){ if(this.currentPage>1) this.currentPage--; },
            nextApprovedPage(){ if(this.approvedCurrentPage<this.approvedTotalPages) this.approvedCurrentPage++; },
            prevApprovedPage(){ if(this.approvedCurrentPage>1) this.approvedCurrentPage--; },

            resetForm() {
                this.form = {group_number:'',research_title:'',program:'',year:'',phase:'',defense_date:'',coordinator:'',status:'Pending',member1:'',member2:'',member3:'',member4:'',member5:''};
            },

            viewDefense(defense){ this.form = {...defense}; this.openViewModal = true; },
            editDefense(defense){ this.form = {...defense}; this.openEditModal = true; },

            updateAppointment() {
                axios.put(`/super_admin/appointment/${this.form.id}`, this.form)
                    .then(res => {
                        const index = this.defenses.findIndex(d => d.id === this.form.id);
                        if(index !== -1){
                            this.defenses[index] = res.data.defense;
                        }
                        this.showNotification(res.data.message);
                        this.openEditModal = false;
                    })
                    .catch(() => this.showNotification('Failed to update appointment.'));
            },

            archiveDefense(defense){
                if(!confirm('Archive this appointment?')) return;
                axios.delete(`/super_admin/appointment/${defense.id}`)
                    .then(res => {
                        this.defenses = this.defenses.filter(d=>d.id!==defense.id);
                        this.showNotification(res.data.message);
                    })
                    .catch(() => this.showNotification('Failed to archive appointment.'));
            },

            showNotification(msg){
                this.notification.message = msg;
                this.notification.show=true;
                setTimeout(()=>this.notification.show=false,3000);
            },

            formatDate(date){ return new Date(date).toLocaleString(); }
        }
    }
    </script>
</x-super_admin-layout>
