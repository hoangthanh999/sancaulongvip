const ctx = document.getElementById('pricingChart');

if (ctx && typeof chartData !== 'undefined') {
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.labels,
            datasets: [{
                label: 'Giá (VNĐ)',
                data: chartData.prices,
                backgroundColor: chartData.backgroundColor,
                borderColor: chartData.borderColor,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            return 'Giá: ' + context.parsed.y.toLocaleString('vi-VN') + 'đ/giờ';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function (value) {
                            return value.toLocaleString('vi-VN') + 'đ';
                        }
                    }
                },
                x: {
                    ticks: {
                        maxRotation: 45,
                        minRotation: 45
                    }
                }
            }
        }
    });
}
