document.addEventListener('DOMContentLoaded', () => {
    // Render ROI vs Delta-V Chart if canvas exists
    const canvas = document.getElementById('roiChart');
    if (canvas) {
        // Data is passed via a data attribute in PHP
        const rawData = canvas.dataset.chartData;
        if (rawData) {
            const data = JSON.parse(rawData);
            
            new Chart(canvas, {
                type: 'bubble',
                data: {
                    datasets: [{
                        label: 'Top Asteroid Targets',
                        data: data.map(d => ({
                            x: parseFloat(d.delta_v_kms),
                            y: parseFloat(d.resource_value_usd) / 1000000000, // Billions
                            r: Math.max(5, parseFloat(d.roi_score) / 5), // Size by ROI
                            name: d.name,
                            roi: d.roi_score
                        })),
                        backgroundColor: 'rgba(59, 130, 246, 0.6)',
                        borderColor: 'rgba(59, 130, 246, 1)',
                        borderWidth: 1,
                        hoverBackgroundColor: 'rgba(139, 92, 246, 0.8)',
                        hoverBorderColor: 'rgba(139, 92, 246, 1)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            titleColor: '#fff',
                            bodyColor: '#cbd5e1',
                            borderColor: 'rgba(255,255,255,0.1)',
                            borderWidth: 1,
                            padding: 12,
                            callbacks: {
                                label: function(context) {
                                    const point = context.raw;
                                    return [
                                        `Target: ${point.name}`,
                                        `Est. Value: $${point.y.toFixed(2)}B`,
                                        `Delta-V Proxy: ${point.x.toFixed(2)} km/s`,
                                        `ROI Score: ${point.roi}`
                                    ];
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            title: { display: true, text: 'Delta-V Proxy (Cost) - km/s', color: '#94a3b8' },
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: '#94a3b8' }
                        },
                        y: {
                            title: { display: true, text: 'Estimated Value (Billions USD)', color: '#94a3b8' },
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: '#94a3b8' }
                        }
                    }
                }
            });
        }
    }
});
