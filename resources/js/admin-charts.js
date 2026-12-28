import Chart from 'chart.js/auto';

function hexToRgba(hex, alpha) {
    const clean = hex.replace('#', '');
    if (clean.length !== 6) {
        return `rgba(6, 95, 70, ${alpha})`;
    }
    const r = parseInt(clean.slice(0, 2), 16);
    const g = parseInt(clean.slice(2, 4), 16);
    const b = parseInt(clean.slice(4, 6), 16);
    return `rgba(${r}, ${g}, ${b}, ${alpha})`;
}

document.addEventListener('DOMContentLoaded', () => {
    const styles = getComputedStyle(document.documentElement);
    const primary = styles.getPropertyValue('--color-primary').trim() || '#065f46';
    const accent = styles.getPropertyValue('--color-accent').trim() || '#8cc63f';
    const textSecondary = styles.getPropertyValue('--color-text-secondary').trim() || '#475569';
    const textMuted = styles.getPropertyValue('--color-text-muted').trim() || '#64748b';

    const trendCtx = document.getElementById('trendChart');
    if (trendCtx && trendCtx.dataset.labels) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: JSON.parse(trendCtx.dataset.labels),
                datasets: [
                    {
                        label: 'Kunjungan Portal',
                        data: JSON.parse(trendCtx.dataset.visits || '[]'),
                        borderColor: primary,
                        backgroundColor: hexToRgba(primary, 0.08),
                        borderWidth: 2,
                        pointRadius: 2,
                        pointHoverRadius: 4,
                        tension: 0.3,
                        fill: true,
                    },
                    {
                        label: 'Akses Materi',
                        data: JSON.parse(trendCtx.dataset.clicks || '[]'),
                        borderColor: accent,
                        backgroundColor: hexToRgba(accent, 0.1),
                        borderWidth: 2,
                        pointRadius: 2,
                        pointHoverRadius: 4,
                        tension: 0.3,
                        fill: true,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            usePointStyle: true,
                            boxWidth: 8,
                            color: textSecondary,
                        },
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: textMuted },
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(15, 23, 42, 0.06)' },
                        border: { display: false },
                        ticks: { precision: 0, color: textMuted },
                    },
                },
            },
        });
    }

    const sourceCtx = document.getElementById('sourceChart');
    if (sourceCtx && sourceCtx.dataset.values) {
        new Chart(sourceCtx, {
            type: 'doughnut',
            data: {
                labels: ['Scan QR Code', 'Akses Langsung'],
                datasets: [
                    {
                        data: JSON.parse(sourceCtx.dataset.values),
                        backgroundColor: [primary, accent],
                        borderWidth: 0,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 8,
                            padding: 16,
                            color: textSecondary,
                        },
                    },
                },
            },
        });
    }
});
