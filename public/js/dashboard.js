// public/js/dashboard.js

document.addEventListener('DOMContentLoaded', function () {
    // Pengaturan warna tema gelap yang selaras dengan Forj & DaisyUI
    const chartGridColor = 'rgba(255, 255, 255, 0.08)';
    const chartTextColor = 'rgba(255, 255, 255, 0.6)';

    // 1. Inisialisasi Grafik Strength Progression (1RM)
    const strengthCanvas = document.getElementById('strengthChart');
    if (strengthCanvas && typeof Chart !== 'undefined') {
        const dates = JSON.parse(strengthCanvas.dataset.dates || '[]');
        const values = JSON.parse(strengthCanvas.dataset.values || '[]');

        new Chart(strengthCanvas, {
            type: 'line',
            data: {
                labels: dates,
                datasets: [{
                    label: 'Est. 1RM (kg)',
                    data: values,
                    borderColor: '#7480FF',                     // Warna Primary Forj
                    backgroundColor: 'rgba(116, 128, 255, 0.15)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,                              // Garis kurva halus
                    pointBackgroundColor: '#7480FF',
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1f2937',
                        titleColor: '#ffffff',
                        bodyColor: '#7480FF',
                        displayColors: false,
                        callbacks: {
                            label: function (context) {
                                return context.parsed.y + ' kg (1RM)';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: chartGridColor },
                        ticks: { color: chartTextColor, font: { size: 10 } }
                    },
                    y: {
                        grid: { color: chartGridColor },
                        ticks: {
                            color: chartTextColor,
                            font: { size: 10 },
                            callback: function (value) { return value + ' kg'; }
                        }
                    }
                }
            }
        });
    }

    // 2. Inisialisasi Grafik Bodyweight Trend
    const bwCanvas = document.getElementById('bodyweightChart');
    if (bwCanvas && typeof Chart !== 'undefined') {
        const dates = JSON.parse(bwCanvas.dataset.dates || '[]');
        const values = JSON.parse(bwCanvas.dataset.values || '[]');

        new Chart(bwCanvas, {
            type: 'line',
            data: {
                labels: dates,
                datasets: [{
                    label: 'Berat Badan (kg)',
                    data: values,
                    borderColor: '#36D399',                     // Warna Emerald Accent
                    backgroundColor: 'rgba(54, 211, 153, 0.12)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#36D399',
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1f2937',
                        titleColor: '#ffffff',
                        bodyColor: '#36D399',
                        displayColors: false,
                        callbacks: {
                            label: function (context) {
                                return context.parsed.y + ' kg';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: chartGridColor },
                        ticks: { color: chartTextColor, font: { size: 10 } }
                    },
                    y: {
                        grid: { color: chartGridColor },
                        ticks: {
                            color: chartTextColor,
                            font: { size: 10 },
                            callback: function (value) { return value + ' kg'; }
                        }
                    }
                }
            }
        });
    }
});