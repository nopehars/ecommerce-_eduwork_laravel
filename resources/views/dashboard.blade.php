<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="p-4 bg-gray-900  text-white rounded-lg shadow ">
                            <div class="flex items-center mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#FFFFFF"><path d="M186.67-662.67v476h586.66v-476H640V-328l-160-80-160 80v-334.67H186.67Zm0 542.67q-27.5 0-47.09-19.58Q120-159.17 120-186.67v-519q0-11.25 3.5-21.7t10.5-19.3l51.33-67.66q9-12 23.13-18.84Q222.59-840 238-840h483.33q15.42 0 29.54 6.83Q765-826.33 774-814.33l52 67.66q7 8.85 10.5 19.3 3.5 10.45 3.5 21.7v519q0 27.5-19.58 47.09Q800.83-120 773.33-120H186.67Zm16.66-609.33H756l-35.61-44H238.67l-35.34 44Zm183.34 66.66V-436L480-482.67 573.33-436v-226.67H386.67Zm-200 0H773.33 186.67Z"/></svg>
                                <h3 class="text-lg font-semibold">Total Products</h3>
                            </div>
                                <p class="text-2xl">{{ $totalProducts }}</p>
                        </div>
                        <div class="p-4 bg-gray-900  text-white rounded-lg shadow">
                            <div class="flex items-center mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#FFFFFF"><path d="m80-520 200-360 200 360H80Zm200.67 400q-66 0-113-47t-47-113q0-67 47-113.5t113-46.5q66 0 113 47t47 113q0 66-47 113t-113 47Zm0-66.67q39 0 66.16-27.16Q374-241 374-280t-27.17-66.17q-27.16-27.16-66.16-27.16t-66.17 27.16Q187.33-319 187.33-280t27.17 66.17q27.17 27.16 66.17 27.16Zm-87.34-400h173.34L280-742.33l-86.67 155.66ZM520-120v-320h320v320H520Zm66.67-66.67h186.66v-186.66H586.67v186.66ZM680-520q-57-48-95.5-81T523-659q-23-25-33-47t-10-47q0-45 31.5-76t78.5-31q26.33 0 50.17 12.17Q664-835.67 680-813q16-22.67 39.83-34.83Q743.67-860 770-860q47 0 78.5 31t31.5 76q0 25-10 47t-33 47q-23 25-61.5 58T680-520Zm0-87.67q80.67-66.66 107-95Q813.33-731 813.33-751q0-18.98-11.07-30.66-11.07-11.67-30.26-11.67-12.07 0-23.53 6.5-11.47 6.5-28.8 22.5L680-726.67l-39.67-37.66q-17.11-16.24-28.72-22.62-11.61-6.38-23.61-6.38-19.19 0-30.26 11.67-11.07 11.68-11.07 30.66 0 20 26.33 48.33 26.33 28.34 107 95Zm0-93.33Zm-400 36.33Zm.67 384.67ZM680-280Z"/></svg>
                                <h3 class="text-lg font-semibold">Total Categories</h3>
                            </div>
                            <p class="text-2xl">{{ $totalCategories }}</p>
                        </div>
                        <div class="p-4 bg-gray-900  text-white rounded-lg shadow">
                            <div class="flex items-center mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#FFFFFF"><path d="M468-240q-96-5-162-74t-66-166q0-100 70-170t170-70q97 0 166 66t74 162.67L650-513q-11.67-60.67-58.67-100.5T480-653.33q-72 0-122.67 50.66Q306.67-552 306.67-480q0 63.67 39.83 111T447-310l21 70Zm48 158q-9 1.33-18 1.67-9 .33-18 .33-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 9-.33 18-.34 9-1.67 18l-64.67-20v-16q0-139.33-97-236.33t-236.33-97q-139.33 0-236.33 97t-97 236.33q0 139.33 97 236.33t236.33 97h16L516-82Zm305 22L650-231 600-80 480-480l400 120-151 50 171 171-79 79Z"/></svg>
                                <h3 class="text-lg font-semibold">Total Clicks</h3>
                            </div>
                            <p class="text-2xl">{{ $totalClicks }}</p>
                        </div>

                    </div>

                    <!-- Chart Penjualan -->
                    <div class="mt-10">
                        <h3 class="text-lg font-semibold mb-4">Penjualan 7 Hari Terakhir</h3>
                        <canvas id="salesChart" height="100"></canvas>
                    </div>

            </div>
        </div>
    </div>
     <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');

        // Data dummy penjualan 7 hari terakhir
        const salesData = {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [{
                label: 'Penjualan (unit)',
                data: [16, 99, 69, 88, 75, 80, 90],
                backgroundColor: 'rgba(99, 102, 241, 0.5)', // indigo-500
                borderColor: 'rgb(99, 102, 241)',
                borderWidth: 2,
                fill: true,
                tension: 0.3,
                pointBackgroundColor: 'rgb(99, 102, 241)'
            }]
        };

        const chartConfig = {
            type: 'line',
            data: salesData,
            options: {
                responsive: true,
                plugins: {
                    legend: { display: true, position: 'top', labels: { color: '#fff' } },
                },
                scales: {
                    x: {
                        ticks: { color: '#fff' },
                        grid: { color: 'rgba(255,255,255,0.1)' }
                    },
                    y: {
                        ticks: { color: '#fff' },
                        grid: { color: 'rgba(255,255,255,0.1)' }
                    }
                }
            }
        };

        new Chart(ctx, chartConfig);
    </script>
</x-app-layout>
