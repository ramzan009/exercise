<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-2xl">Visits statistics</h2>
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



                <div style="width: 900px; height: 400px;">
                    <canvas id="hours"></canvas>
                </div>

                <div style="width: 500px; height: 500px;">
                    <canvas id="cities"></canvas>
                </div>

                <script>
                    async function load() {
                        const res = await fetch('/api/v1/stats');
                        const data = await res.json();

                        new Chart(document.getElementById('hours'), {
                            type: 'bar',
                            data: {
                                labels: data.hours.map(i => i.hour),
                                datasets: [{
                                    label: 'Посещения по часам',
                                    data: data.hours.map(i => i.total)
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false
                            }
                        });
                        new Chart(document.getElementById('cities'), {
                            type: 'pie',
                            data: {
                                labels: data.cities.map(i => i.city ?? 'unknown'),
                                datasets: [{
                                    data: data.cities.map(i => i.total)
                                }]
                            }
                        });
                    }

                    load();
                </script>
            </div>
        </div>
    </div>
</x-app-layout>
