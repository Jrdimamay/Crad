<x-admin-layout>
    <x-slot name="header">
        Admin Dashboard
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
<div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
                <p class="text-gray-600 mt-1">Overview of students and teachers</p>
            </div>
            <!-- Role Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 border-b border-black">

                <!-- College -->
                <div class="bg-white shadow rounded-lg p-4 flex items-center border border-gray-200">
                    <div class="p-2 bg-blue-500 text-white rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="ml-2">
                        <h3 class="text-sm font-medium text-gray-600">College</h3>
                        <p class="text-lg font-bold text-gray-900">{{ $totalCollege }}</p>
                    </div>
                </div>

              <!-- Senior High -->
                <div class="bg-white shadow rounded-lg p-4 flex items-center border border-gray-200">
                    <div class="p-2 bg-green-500 text-white rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a2 2 0 00-2 2v7a2 2 0 002 2h10a2 2 0 002-2V9a2 2 0 00-2-2h-1V6a4 4 0 00-4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-2">
                        <h3 class="text-sm font-medium text-gray-600">Senior High</h3>
                        <p class="text-lg font-bold text-gray-900">{{ $totalSeniorHigh }}</p>
                    </div>
                </div>
                <!-- Teacher -->
                <div class="bg-white shadow rounded-lg p-4 flex items-center border border-gray-200">
                    <div class="p-2 bg-yellow-500 text-white rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18M3 6h18M3 18h18" />
                        </svg>
                    </div>
                    <div class="ml-2">
                        <h3 class="text-sm font-medium text-gray-600">Teacher</h3>
                        <p class="text-lg font-bold text-gray-900">{{ $totalTeacher }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-4 rounded shadow">Senior High: {{ $totalSeniorHigh }}</div>
            <div class="bg-white p-4 rounded shadow">College: {{ $totalCollege }}</div>
            <div class="bg-white p-4 rounded shadow">Teachers: {{ $totalTeacher }}</div>
        </div>

      <h2 class="text-xl font-semibold mb-4">Announcements</h2>
@include('announcements.list', ['announcements' => $announcements])
{{ $announcements->links() }}
<div class="py-10">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 flex flex-col md:flex-row md:space-x-6 space-y-6 md:space-y-0">

        <!-- Bar Chart -->
        <div class="bg-white shadow-sm rounded-lg p-6 border border-gray-500 flex-1">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Student and Teacher Management Status ({{ now()->year }})</h3>
            <canvas id="adminRoleChart"style="max-height:300px;"></canvas>
        </div>

        <!-- Pie Chart -->
        <div class="bg-white shadow-sm rounded-lg p-6 border border-gray-500 flex-1">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Student and Teacher Status Distribution ({{ now()->year }})</h3>
            <canvas id="adminPieChart"style="max-height:300px;"></canvas>
        </div>

    </div>
</div>


    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const adminBarCtx = document.getElementById('adminRoleChart').getContext('2d');
        new Chart(adminBarCtx, {
            type: 'bar',
            data: {
                labels: ['College', 'Senior High', 'Teacher'],
                datasets: [{
                    label: 'Total Users',
                    data: [
                        {{ $totalCollege }},
                        {{ $totalSeniorHigh }},
                        {{ $totalTeacher }}
                    ],
                    backgroundColor: ['#3b82f6','#10b981','#f59e0b'],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: { label: (ctx) => ` ${ctx.raw} users` }
                    }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });

        const adminPieCtx = document.getElementById('adminPieChart').getContext('2d');
        new Chart(adminPieCtx, {
            type: 'pie',
            data: {
                labels: ['College', 'Senior High', 'Teacher'],
                datasets: [{
                    label: 'User Roles',
                    data: [
                        {{ $totalCollege }},
                        {{ $totalSeniorHigh }},
                        {{ $totalTeacher }}
                    ],
                    backgroundColor: ['#3b82f6','#10b981','#f59e0b'],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'right' },
                    tooltip: {
                        callbacks: { label: (ctx) => `${ctx.label}: ${ctx.raw} users` }
                    }
                }
            }
        });
    </script>
</x-admin-layout>

  