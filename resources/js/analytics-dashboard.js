import Chart from 'chart.js/auto';

const analyticsRoot = document.querySelector('[data-analytics-url]');
const summaryUrl = analyticsRoot?.dataset.analyticsUrl ?? '/analytics/summary';

async function fetchSummary() {
    const response = await fetch(`${summaryUrl}?hours=48&city_limit=10`, {
        headers: { Accept: 'application/json' },
        credentials: 'same-origin',
    });

    if (!response.ok) {
        throw new Error(`Analytics request failed: ${response.status}`);
    }

    return response.json();
}

function buildLineChart(ctx, labels, values) {
    return new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [
                {
                    label: 'Уникальные визиты',
                    data: values,
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.15)',
                    fill: true,
                    tension: 0.25,
                },
            ],
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
            },
        },
    });
}

function buildCityPieChart(ctx, labels, values) {
    const palette = [
        'rgba(16, 185, 129, 0.75)',
        'rgba(59, 130, 246, 0.75)',
        'rgba(245, 158, 11, 0.75)',
        'rgba(239, 68, 68, 0.75)',
        'rgba(139, 92, 246, 0.75)',
        'rgba(236, 72, 153, 0.75)',
    ];
    const colors = labels.map((_, i) => palette[i % palette.length]);

    return new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels,
            datasets: [
                {
                    label: 'По городам',
                    data: values,
                    backgroundColor: colors,
                    borderWidth: 1,
                },
            ],
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' },
            },
        },
    });
}

async function boot() {
    const hourCanvas = document.getElementById('chart-visits-hour');
    const cityCanvas = document.getElementById('chart-visits-city');

    if (!hourCanvas || !cityCanvas) {
        return;
    }

    try {
        const data = await fetchSummary();
        const byHour = data.visits_by_hour ?? [];
        const byCity = data.visits_by_city ?? [];

        buildLineChart(
            hourCanvas.getContext('2d'),
            byHour.map((r) => r.label),
            byHour.map((r) => r.total),
        );

        buildCityPieChart(
            cityCanvas.getContext('2d'),
            byCity.map((r) => r.label),
            byCity.map((r) => r.total),
        );
    } catch (e) {
        console.error(e);
        const el = document.getElementById('analytics-error');
        if (el) {
            el.textContent = 'Не удалось загрузить аналитику.';
        }
    }
}

boot();
