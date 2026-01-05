<div class="p-4 space-y-6">

    <!-- Summary Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <!-- Total Income -->
        <div class="bg-green-600 p-6 rounded-xl shadow-lg text-white flex items-center space-x-4">
            <!-- Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 opacity-90" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-10v.01M12 18v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>

            <div>
                <h3 class="text-lg font-medium opacity-90">Total Income</h3>
                <p class="text-2xl font-bold">{{ number_format($totalIncome, 2) }} Php</p>
            </div>
        </div>

        <!-- Users -->
        <div class="bg-green-600 p-6 rounded-xl shadow-lg text-white flex items-center space-x-4">
            <!-- Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 opacity-90" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M17 20h5v-2a4 4 0 00-5-4m-5 6H2v-2a4 4 0 015-4m4-4a4 4 0 110-8 4 4 0 010 8zm6 0a4 4 0 110-8 4 4 0 010 8z" />
            </svg>

            <div>
                <h3 class="text-lg font-medium opacity-90">Number of Users</h3>
                <p class="text-2xl font-bold">{{ $numberOfUsers }}</p>
            </div>
        </div>

        <!-- Assigned Orders -->
        <div class="bg-green-600 p-6 rounded-xl shadow-lg text-white flex items-center space-x-4">
            <!-- Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 opacity-90" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M3 3h18M9 3v18m6-18v18M3 9h18m-9 0v12" />
            </svg>

            <div>
                <h3 class="text-lg font-medium opacity-90">Assigned Orders</h3>
                <p class="text-2xl font-bold">{{ $assignedOrders }}</p>
            </div>
        </div>

    </div>

    <!-- Charts Section -->
    <div class="space-y-6">

        <!-- Daily Chart -->
        <div class="bg-white p-4 rounded-xl shadow-md">
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Daily Income</h3>
            <canvas id="dailyChart" height="140"></canvas>
        </div>

        <!-- Weekly Chart -->
        <div class="bg-white p-4 rounded-xl shadow-md">
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Weekly Income</h3>
            <canvas id="weeklyChart" height="140"></canvas>
        </div>

        <!-- Monthly Chart -->
        <div class="bg-white p-4 rounded-xl shadow-md">
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Monthly Income</h3>
            <canvas id="monthlyChart" height="140"></canvas>
        </div>

        <!-- Yearly Chart -->
        <div class="bg-white p-4 rounded-xl shadow-md">
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Yearly Income</h3>
            <canvas id="yearlyChart" height="140"></canvas>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const greenBorder = 'rgba(34, 197, 94, 1)';
            const greenBg = 'rgba(34, 197, 94, 0.2)';

            const chartOptions = {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return `Income: ${tooltipItem.raw} Php`;
                            }
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) { return value + ' Php'; }
                        }
                    }
                }
            };

            new Chart(document.getElementById('dailyChart'), {
                type: 'bar',
                data: {
                    labels: @json(array_keys($dailySales)),
                    datasets: [{
                        data: @json(array_values($dailySales)),
                        backgroundColor: greenBg,
                        borderColor: greenBorder,
                        borderWidth: 2
                    }]
                },
                options: chartOptions
            });

            new Chart(document.getElementById('weeklyChart'), {
                type: 'bar',
                data: {
                    labels: @json(array_keys($weeklySales)),
                    datasets: [{
                        data: @json(array_values($weeklySales)),
                        backgroundColor: greenBg,
                        borderColor: greenBorder,
                        borderWidth: 2
                    }]
                },
                options: chartOptions
            });

            new Chart(document.getElementById('monthlyChart'), {
                type: 'bar',
                data: {
                    labels: @json(array_keys($monthlySales)),
                    datasets: [{
                        data: @json(array_values($monthlySales)),
                        backgroundColor: greenBg,
                        borderColor: greenBorder,
                        borderWidth: 2
                    }]
                },
                options: chartOptions
            });

            new Chart(document.getElementById('yearlyChart'), {
                type: 'bar',
                data: {
                    labels: @json(array_keys($yearlySales)),
                    datasets: [{
                        data: @json(array_values($yearlySales)),
                        backgroundColor: greenBg,
                        borderColor: greenBorder,
                        borderWidth: 2
                    }]
                },
                options: chartOptions
            });

        });
    </script>

</div>
