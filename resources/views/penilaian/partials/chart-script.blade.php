@if ($chart->whereNotNull('target')->isNotEmpty())
    <script src="{{ asset('portal/vendor/chart.js/Chart.min.js') }}"></script>
    <script>
        (() => {
            const canvas = document.getElementById('radarChart');
            if (!canvas || !window.Chart) {
                return;
            }

            const labels = @json($chart->pluck('label'));
            const compact = canvas.parentElement.clientWidth < 360;
            const labelPattern = compact ? /.{1,13}(?:\s|$)|\S+/g : /.{1,22}(?:\s|$)|\S+/g;
            const formatNumber = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 });
            const chart = new Chart(canvas, {
                type: 'radar',
                data: {
                    labels: labels.map(label => {
                        const lines = String(label || '').match(labelPattern) || [''];
                        return lines.map(line => line.trim());
                    }),
                    datasets: [{
                        label: 'Target',
                        data: @json($chart->pluck('target')),
                        borderColor: '#627a8c',
                        backgroundColor: 'rgba(98, 122, 140, 0.08)',
                        pointBackgroundColor: '#627a8c',
                        pointRadius: 3,
                        borderWidth: 2,
                        borderDash: [6, 4]
                    }, {
                        label: 'Nilai tercapai',
                        data: @json($chart->pluck('score')),
                        borderColor: '#008453',
                        backgroundColor: 'rgba(0, 166, 94, 0.19)',
                        pointBackgroundColor: '#008453',
                        pointRadius: 3,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 0 },
                    layout: { padding: compact ? 4 : 12 },
                    legend: { display: false },
                    scale: {
                        angleLines: { color: '#dce7e2' },
                        gridLines: { color: '#dce7e2' },
                        pointLabels: { fontColor: '#334b43', fontSize: compact ? 9 : 11 },
                        ticks: { beginAtZero: true, maxTicksLimit: 5, showLabelBackdrop: false, fontColor: '#60736b' }
                    },
                    tooltips: {
                        callbacks: {
                            title: items => labels[items[0].index],
                            label: (item, data) => data.datasets[item.datasetIndex].label + ': ' + formatNumber.format(item.value)
                        }
                    },
                    onClick: event => {
                        const [point] = chart.getElementAtEvent(event);
                        const link = point && document.querySelector('[data-chart-index="' + point._index + '"]');
                        if (link) {
                            link.click();
                        }
                    }
                }
            });
        })();
    </script>
@endif
