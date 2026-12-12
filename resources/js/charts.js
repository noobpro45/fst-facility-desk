import {
    ArcElement,
    BarController,
    BarElement,
    CategoryScale,
    Chart,
    DoughnutController,
    Legend,
    LinearScale,
    Tooltip,
} from 'chart.js';

Chart.register(
    ArcElement,
    BarElement,
    BarController,
    DoughnutController,
    CategoryScale,
    LinearScale,
    Tooltip,
    Legend,
);

const UI_FONT = "'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif";
const MONO_FONT = "'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, monospace";

export function initDashboardCharts() {
    const statusCanvas = document.getElementById('reports-status-chart');
    const categoryCanvas = document.getElementById('reports-category-chart');

    if (statusCanvas) {
        renderStatusDoughnut(statusCanvas);
    }

    if (categoryCanvas) {
        renderCategoryBar(categoryCanvas);
    }
}

function parseCanvasPayload(canvas) {
    try {
        return JSON.parse(canvas.dataset.payload || '{}');
    } catch {
        return {};
    }
}

function renderStatusDoughnut(canvas) {
    const payload = parseCanvasPayload(canvas);
    const values = Array.isArray(payload.values) ? payload.values : [];
    const labels = Array.isArray(payload.labels) ? payload.labels : [];
    const colors = Array.isArray(payload.colors) ? payload.colors : ['#D97706', '#1E3A8A', '#047857', '#94A3B8'];
    const total = values.reduce((acc, num) => acc + Number(num || 0), 0);
    const isEmpty = total === 0;

    return new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: isEmpty ? [payload.emptyLabel || '0'] : labels,
            datasets: [
                {
                    data: isEmpty ? [1] : values,
                    backgroundColor: isEmpty ? ['#E2E8F0'] : colors,
                    borderColor: '#FFFFFF',
                    borderWidth: isEmpty ? 0 : 2,
                    hoverOffset: isEmpty ? 0 : 4,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    enabled: !isEmpty,
                    backgroundColor: '#0F172A',
                    titleFont: { family: UI_FONT, size: 12, weight: '600' },
                    bodyFont: { family: MONO_FONT, size: 12 },
                    padding: 10,
                    cornerRadius: 8,
                    displayColors: true,
                },
            },
        },
    });
}

function renderCategoryBar(canvas) {
    const payload = parseCanvasPayload(canvas);
    const labels = Array.isArray(payload.labels) ? payload.labels : [];
    const active = Array.isArray(payload.active) ? payload.active : [];
    const completed = Array.isArray(payload.completed) ? payload.completed : [];

    return new Chart(canvas, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: payload.activeSeriesLabel || 'Active',
                    data: active,
                    backgroundColor: '#047857',
                    hoverBackgroundColor: '#065F46',
                    borderRadius: 4,
                    barThickness: 14,
                },
                {
                    label: payload.completedSeriesLabel || 'Closed',
                    data: completed,
                    backgroundColor: '#CBD5E1',
                    hoverBackgroundColor: '#94A3B8',
                    borderRadius: 4,
                    barThickness: 14,
                },
            ],
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    stacked: true,
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        stepSize: 1,
                        color: '#64748B',
                        font: { family: MONO_FONT, size: 11 },
                    },
                    grid: {
                        color: '#F1F5F9',
                    },
                    border: {
                        color: '#E2E8F0',
                    },
                },
                y: {
                    stacked: true,
                    ticks: {
                        color: '#334155',
                        font: { family: UI_FONT, size: 12, weight: '500' },
                    },
                    grid: {
                        display: false,
                    },
                    border: {
                        color: '#E2E8F0',
                    },
                },
            },
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: {
                        boxWidth: 10,
                        boxHeight: 10,
                        useBorderRadius: true,
                        borderRadius: 2,
                        color: '#475569',
                        font: { family: UI_FONT, size: 11, weight: '500' },
                    },
                },
                tooltip: {
                    backgroundColor: '#0F172A',
                    titleFont: { family: UI_FONT, size: 12, weight: '600' },
                    bodyFont: { family: MONO_FONT, size: 12 },
                    padding: 10,
                    cornerRadius: 8,
                },
            },
        },
    });
}
