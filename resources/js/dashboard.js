const chartDataElement = document.getElementById('dashboard-chart-data');
const chartData = JSON.parse(chartDataElement.textContent);

new window.Chart(document.getElementById('tipoActivos'), {
    type: 'bar',
    data: {
        labels: ['CPU', 'Monitores', 'Teléfonos', 'Portátiles'],
        datasets: [{
            data: chartData.types,
            backgroundColor: ['#0d6efd', '#198754', '#dc3545', '#6c757d'],
        }],
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false,
            },
        },
    },
});

new window.Chart(document.getElementById('estadoActivos'), {
    type: 'doughnut',
    data: {
        labels: ['Activos', 'Inactivos'],
        datasets: [{
            data: chartData.states,
            backgroundColor: ['#8addb6', '#dc356d'],
        }],
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
            },
        },
    },
});
