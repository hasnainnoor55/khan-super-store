/* =====================================================================
   KHAN SUPER STORE: admin dashboard charts (Chart.js)
   ===================================================================== */
(() => {
    'use strict';

    const data = window.ADMIN_CHARTS;
    if (!data || typeof Chart === 'undefined') return;

    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.color = '#6b7a72';
    Chart.defaults.plugins.legend.labels.usePointStyle = true;

    const money = (value) => 'Rs. ' + Number(value).toLocaleString('en-PK', { maximumFractionDigits: 0 });
    const short = (value) => {
        if (value >= 1000000) return (value / 1000000).toFixed(1).replace(/\.0$/, '') + 'M';
        if (value >= 1000) return (value / 1000).toFixed(1).replace(/\.0$/, '') + 'k';
        return value;
    };
    const showEmpty = (id, empty) => document.getElementById(id)?.classList.toggle('show', empty);
    const sum = (list) => list.reduce((total, value) => total + Number(value), 0);
    const grid = { color: 'rgba(0, 0, 0, .05)' };

    /* ---------------- Sales (line) ---------------- */
    const salesCanvas = document.getElementById('salesChart');
    const salesChart = salesCanvas && new Chart(salesCanvas, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'Sales',
                data: [],
                borderColor: '#138a4f',
                borderWidth: 3,
                tension: 0.35,
                fill: true,
                pointRadius: 3,
                pointHoverRadius: 6,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#138a4f',
                pointBorderWidth: 2,
                backgroundColor: (context) => {
                    const { ctx, chartArea } = context.chart;
                    if (!chartArea) return 'rgba(19, 138, 79, .15)';
                    const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                    gradient.addColorStop(0, 'rgba(19, 138, 79, .35)');
                    gradient.addColorStop(1, 'rgba(19, 138, 79, 0)');
                    return gradient;
                },
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: (item) => ' ' + money(item.parsed.y) } },
            },
            scales: {
                x: { grid: { display: false }, ticks: { maxTicksLimit: 8 } },
                y: { beginAtZero: true, grid, ticks: { callback: (value) => short(value) } },
            },
        },
    });

    /* ---------------- Orders (bars) ---------------- */
    const ordersCanvas = document.getElementById('ordersChart');
    const ordersChart = ordersCanvas && new Chart(ordersCanvas, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'Orders',
                data: [],
                backgroundColor: '#ff8a1f',
                hoverBackgroundColor: '#e26f00',
                borderRadius: 6,
                maxBarThickness: 28,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { maxTicksLimit: 8 } },
                y: { beginAtZero: true, grid, ticks: { precision: 0 } },
            },
        },
    });

    /* ---------------- Order status (doughnut) ---------------- */
    const statusCanvas = document.getElementById('statusChart');
    if (statusCanvas) {
        new Chart(statusCanvas, {
            type: 'doughnut',
            data: {
                labels: data.status.labels,
                datasets: [{
                    data: data.status.values,
                    backgroundColor: data.status.colors,
                    borderColor: '#fff',
                    borderWidth: 3,
                    hoverOffset: 8,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 8, padding: 14 } } },
            },
        });
        showEmpty('statusEmpty', sum(data.status.values) === 0);
    }

    /* ---------------- Top products (horizontal bars) ---------------- */
    const topCanvas = document.getElementById('topChart');
    if (topCanvas) {
        new Chart(topCanvas, {
            type: 'bar',
            data: {
                labels: data.top.labels,
                datasets: [{
                    label: 'Units sold',
                    data: data.top.values,
                    backgroundColor: '#138a4f',
                    hoverBackgroundColor: '#0b5d34',
                    borderRadius: 6,
                    maxBarThickness: 22,
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, grid, ticks: { precision: 0 } },
                    y: {
                        grid: { display: false },
                        ticks: {
                            callback(value) {
                                const label = this.getLabelForValue(value);
                                return label.length > 16 ? label.slice(0, 15) + '…' : label;
                            },
                        },
                    },
                },
            },
        });
        showEmpty('topEmpty', data.top.values.length === 0);
    }

    /* ---------------- 7 days / 30 days / 12 months ---------------- */
    function setRange(key) {
        const series = data.ranges[key];
        if (!series) return;

        if (salesChart) {
            salesChart.data.labels = series.labels;
            salesChart.data.datasets[0].data = series.sales;
            salesChart.update();
        }
        if (ordersChart) {
            ordersChart.data.labels = series.labels;
            ordersChart.data.datasets[0].data = series.orders;
            ordersChart.update();
        }

        showEmpty('salesEmpty', sum(series.sales) === 0);
        showEmpty('ordersEmpty', sum(series.orders) === 0);

        document.querySelectorAll('[data-range]').forEach((button) => {
            button.classList.toggle('active', button.dataset.range === key);
        });
    }

    document.querySelectorAll('[data-range]').forEach((button) => {
        button.addEventListener('click', () => setRange(button.dataset.range));
    });

    setRange('30d');
})();