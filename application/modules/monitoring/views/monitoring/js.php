<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    $(document).ready(function() {
        $.getJSON("<?= base_url('monitoring/trend_pemulihan') ?>", function(res) {

            // Grafik Tren Waktu Pemulihan (Garis)
            var recoveryTrendCtx = document.getElementById('recoveryTrendChart').getContext('2d');
            var recoveryTrendChart = new Chart(recoveryTrendCtx, {
                type: 'line',
                data: {
                    labels: res.labels,
                    datasets: [{
                        label: 'Rata-rata Waktu Pemulihan (jam)',
                        data: res.data,
                        backgroundColor: 'rgba(52, 152, 219, 0.1)',
                        borderColor: 'rgba(52, 152, 219, 1)',
                        borderWidth: 2,
                        pointBackgroundColor: 'rgba(52, 152, 219, 1)',
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Jam'
                            }
                        }
                    }
                }
            });
        });

        $(document).ready(function() {
            $.getJSON("<?= base_url('monitoring/kategori_gangguan_chart') ?>", function(res) {
                var outageTypeCtx = $('#outageTypeChart')[0].getContext('2d');
                var outageCauseCtx = $('#outageCauseChart')[0].getContext('2d');

                // Chart Batang
                new Chart(outageTypeCtx, {
                    type: 'bar',
                    data: {
                        labels: res.labels,
                        datasets: [{
                            label: 'Jumlah Gangguan',
                            data: res.data,
                            backgroundColor: [
                                'rgba(231, 76, 60, 0.7)',
                                'rgba(241, 196, 15, 0.7)',
                                'rgba(52, 152, 219, 0.7)',
                                'rgba(46, 204, 113, 0.7)',
                                'rgba(155, 89, 182, 0.7)',
                                'rgba(44, 62, 80, 0.7)',
                                'rgba(149, 165, 166, 0.7)',
                                'rgba(243, 156, 18, 0.7)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Jumlah Gangguan'
                                }
                            }
                        }
                    }
                });

                // Chart Donat
                new Chart(outageCauseCtx, {
                    type: 'doughnut',
                    data: {
                        labels: res.labels,
                        datasets: [{
                            data: res.data,
                            backgroundColor: [
                                'rgba(231, 76, 60, 0.8)',
                                'rgba(241, 196, 15, 0.8)',
                                'rgba(52, 152, 219, 0.8)',
                                'rgba(46, 204, 113, 0.8)',
                                'rgba(149, 165, 166, 0.8)',
                                'rgba(243, 156, 18, 0.8)',
                                'rgba(44, 62, 80, 0.8)',
                                'rgba(155, 89, 182, 0.8)'
                            ],
                            borderColor: 'rgba(255, 255, 255, 0.8)',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        var label = context.label || '';
                                        var value = context.raw || 0;
                                        var total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        var percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                        return label + ': ' + value + ' (' + percentage + '%)';
                                    }
                                }
                            }
                        },
                        cutout: '70%'
                    }
                });
            });
        });


        $(document).ready(function() {
            // ===== DEFAULT PERIODE 12 BULAN TAHUN INI =====
            let today = new Date();
            let firstDayYear = new Date(today.getFullYear(), 0, 1); // 1 Januari tahun ini
            let lastDayYear = new Date(today.getFullYear(), 11, 31); // 31 Desember tahun ini

            // Format ke yyyy-mm-dd agar cocok untuk input[type="date"]
            function formatDate(date) {
                let d = new Date(date),
                    month = '' + (d.getMonth() + 1),
                    day = '' + d.getDate(),
                    year = d.getFullYear();

                if (month.length < 2) month = '0' + month;
                if (day.length < 2) day = '0' + day;

                return [year, month, day].join('-');
            }

            // Set value default di input date
            $('#startDate').val(formatDate(firstDayYear));
            $('#endDate').val(formatDate(lastDayYear));

            // ===== INISIALISASI CHART =====
            let ctx = document.getElementById('tipeGangguanChart').getContext('2d');
            let tipeGangguanChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ["Gangguan Internal", "Gangguan Laporan Masyarakat"],
                    datasets: [{
                        label: 'Jumlah Gangguan',
                        data: [0, 0],
                        backgroundColor: ['#4e73df', '#1cc88a']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Jumlah Gangguan'
                            }
                        }
                    }
                }
            });

            // ===== FUNGSI LOAD DATA =====
            function loadData(start, end) {
                $.ajax({
                    url: "<?= site_url('monitoring/tipe_gangguan_chart') ?>",
                    type: "GET",
                    data: {
                        start_date: start,
                        end_date: end,
                        "<?= $this->security->get_csrf_token_name(); ?>": "<?= $this->security->get_csrf_hash(); ?>"
                    },
                    dataType: "json",
                    success: function(response) {
                        tipeGangguanChart.data.datasets[0].data = [
                            parseInt(response.internal) || 0,
                            parseInt(response.eksternal) || 0
                        ];
                        tipeGangguanChart.update();
                    },
                    error: function(xhr, status, error) {
                        console.error("Gagal load data:", error);
                    }
                });
            }

            // ===== LOAD DATA DEFAULT (1 Jan – 31 Des tahun ini) =====
            loadData(formatDate(firstDayYear), formatDate(lastDayYear));

            // ===== FILTER BUTTON CLICK =====
            $("#filterBtn").on("click", function() {
                let start = $("#startDate").val();
                let end = $("#endDate").val();
                if (!start || !end) {
                    alert("Silakan pilih periode tanggal terlebih dahulu.");
                    return;
                }
                loadData(start, end);
            });
        });


    });
</script>