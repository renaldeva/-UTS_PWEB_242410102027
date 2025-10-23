document.addEventListener("DOMContentLoaded", () => {
    const ctx = document.getElementById("salesChart");
    if (!ctx || !window.mochiData) return;
    new Chart(ctx, {
        type: "bar",
        data: {
            labels: window.mochiData.labels,
            datasets: [{
                label: "Jumlah Penjualan",
                data: window.mochiData.data,
                backgroundColor: "rgba(255, 99, 132, 0.6)",
                borderColor: "rgba(255, 99, 132, 1)",
                borderWidth: 1,
                hoverBackgroundColor: "rgba(255, 159, 64, 0.8)"
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 5
                    }
                }
            },
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: "Grafik Penjualan Mochi 2025"
                }
            }
        }
    });
});
