const chartDataElement = document.getElementById('dashboard-chart-data');

if (chartDataElement) {
    const chartData = JSON.parse(chartDataElement.textContent);

    const colores = [
        '#8f6900',
        '#ffff00',
        '#0d6efd',
        '#6c757d',
        '#0d2a00',
        '#f2d5ff',
        '#198754',
        '#0dcaf0',
        '#808080',
        '#d63384',
		'#00ff00',
        '#f498b1',
        '#6610f2',
        '#fd7e14',
        '#f54021',
        '#f54021',
        '#ea1230',
        '#755c48'
    ];

    const tipoCanvas = document.getElementById('tipoActivos');

    if (tipoCanvas) {
        new window.Chart(tipoCanvas, {
            type: 'bar',

            data: {
                labels: chartData.typeLabels,

                datasets: [{
                    label: 'Activos',
                    data: chartData.types,

                    backgroundColor: chartData.types.map(
                        (_, index) => colores[index % colores.length]
                    ),

                    borderRadius: 5,
                    barThickness: 18
                }]
            },

            options: {
				layout: {
    padding: {
        top: 0,
        bottom: 0,
        left: 0,
        right: 0
    }
},
                indexAxis: 'x',
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        enabled: true
                    }
                },

scales: {
    x: {
        ticks: {
            autoSkip: false,
            maxRotation: 45,
            minRotation: 45,
            font: {
                size: 10
            }
        }
    },

    y: {
        beginAtZero: true,
        ticks: {
            precision: 0
        }
    }
}
            }
        });
    }

    const estadoCanvas = document.getElementById('estadoActivos');

    if (estadoCanvas) {
        new window.Chart(estadoCanvas, {
            type: 'doughnut',

            data: {
                labels: ['Activos', 'Inactivos'],

                datasets: [{
                    data: chartData.states,
                    backgroundColor: ['#8addb6', '#dc356d']
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
}