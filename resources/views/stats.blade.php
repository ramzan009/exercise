@extends('layouts.app')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<h2>Visits statistics</h2>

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

