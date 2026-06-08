document.addEventListener("DOMContentLoaded", function () {

    // ==========================================
    // 1. RENDERER UNTUK PIE / DOUGHNUT CHART
    // ==========================================
    function renderPieChart(canvasId, labels, data, colors, redirectKey = null, chartType = 'pie') {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;

        canvas.style.cursor = redirectKey ? 'pointer' : 'default';

        new Chart(canvas, {
            type: chartType,
            data: {
                labels: labels,
                datasets: [{
                    data: data.map(Number),
                    backgroundColor: colors
                }]
            },
            options: {
                responsive: true,
                // Mengatur rasio aspek agar lingkaran tidak melebar berlebihan ke bawah
                aspectRatio: 1.6, 
                // Memberikan jarak dari tepi agar diagram terlihat lebih kecil dan rapi
                layout: {
                    padding: 10
                },
                plugins: {
                    legend: { 
                        position: 'bottom',
                        labels: {
                            boxWidth: 15, // Mengecilkan kotak warna di legend
                            font: { size: 11 }
                        }
                    }
                },
                onClick: function (evt, elements) {
                    if (!redirectKey || elements.length === 0) return;

                    const index = elements[0].index;
                    let label = this.data.labels[index];
                    let url = '/incidents';

                    // 🔥 STATE (WITH MAPPING)
                    if (redirectKey === 'state') {
                        if (label === 'Open') {
                            label = 'New'; 
                        }
                        url += `?state=${encodeURIComponent(label)}`;
                    }
                    if (redirectKey === 'priority') {
                        url += `?priority=${encodeURIComponent(label)}`;
                    }
                    if (redirectKey === 'category') {
                        url += `?category=${encodeURIComponent(label)}`;
                    }
                    if (redirectKey === 'age') {
                        url += `?age=${encodeURIComponent(label)}`;
                    }

                    window.location.href = url;
                }
            }
        });
    }

    // ==========================================
    // 2. RENDERER UNTUK BAR CHART
    // ==========================================
    function renderBarChart(canvasId, labels, datasets) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: datasets
            },
            options: {
                responsive: true,
                // Menyamakan rasio dengan Pie Chart agar tinggi kotaknya selaras
                aspectRatio: 1.6,
                plugins: {
                    legend: { 
                        position: 'bottom',
                        labels: { boxWidth: 15, font: { size: 11 } }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false } 
                    },
                    y: { 
                        beginAtZero: true, 
                        ticks: { precision: 0 } 
                    }
                }
            }
        });
    }

    // ==========================================
    // 3. RENDERER UNTUK LINE CHART
    // ==========================================
    function renderLineChart(canvasId, labels, datasets) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;

        new Chart(canvas, {
            type: 'line',
            data: {
                labels: labels,
                datasets: datasets
            },
            options: {
                responsive: true,
                // Menyamakan rasio dengan yang lain
                aspectRatio: 1.6,
                plugins: {
                    legend: { 
                        position: 'bottom',
                        labels: { boxWidth: 15, font: { size: 11 } }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false }
                    },
                    y: { 
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Days'
                        }
                    }
                }
            }
        });
    }


    // ==========================================
    // INISIALISASI PIE / DOUGHNUT CHARTS LAMA
    // ==========================================
    const ageCanvas = document.getElementById('ageChart');
    if (ageCanvas) {
        renderPieChart('ageChart', 
            ['1-5 h', '5-10 h', '11-30 h', '31-90 h', '90+ h'], 
            [ageCanvas.dataset['1_5'], ageCanvas.dataset['5_10'], ageCanvas.dataset['11_30'], ageCanvas.dataset['31_90'], ageCanvas.dataset['90_plus']], 
            ['#0dcaf0', '#198754', '#ffc107', '#fd7e14', '#dc3545'], 'age', 'doughnut');
    }

    const statusCanvas = document.getElementById('statusChart');
    if (statusCanvas) {
        renderPieChart('statusChart', 
            ['Open', 'In Progress', 'Resolved', 'Closed'], 
            [statusCanvas.dataset.new, statusCanvas.dataset.inprogress, statusCanvas.dataset.resolved, statusCanvas.dataset.closed], 
            ['#0d6efd', '#ffc107', '#198754', '#6c757d'], 'state');
    }

    const categoryCanvas = document.getElementById('categoryChart');
    if (categoryCanvas) {
        renderPieChart('categoryChart', 
            ['Software', 'Hardware', 'Network', 'Account'], 
            [categoryCanvas.dataset.software, categoryCanvas.dataset.hardware, categoryCanvas.dataset.network, categoryCanvas.dataset.account], 
            ['#6610f2', '#6f42c1', '#d63384', '#20c997'], 'category');
    }


    // ==========================================
    // INISIALISASI CHART BARU (DINAMIS 2025-2026)
    // ==========================================
    
    // Ambil data yang disuntikkan dari Blade
    const chartData = window.dynamicChartData;

    if (chartData) {
        const timeLabels = chartData.labels;

        // 4. Incidents Created (by priority) - Bar Chart
        if (document.getElementById('createdPriorityChart')) {
            const datasetsCreated = [
                { label: 'Critical', data: chartData.createdPriority['Critical'], backgroundColor: '#dc3545' }, // Merah
                { label: 'High',     data: chartData.createdPriority['High'], backgroundColor: '#fd7e14' }, // Oranye
                { label: 'Medium',   data: chartData.createdPriority['Medium'], backgroundColor: '#ffc107' }, // Kuning
                { label: 'Low',      data: chartData.createdPriority['Low'], backgroundColor: '#198754' }  // Hijau
            ];
            renderBarChart('createdPriorityChart', timeLabels, datasetsCreated);
        }

        // 5. Mean Time To Resolve (by priority) - Line Chart
        if (document.getElementById('mttrChart')) {
            const datasetsMTTR = [
                { label: 'Critical', data: chartData.mttr['Critical'], borderColor: '#dc3545', fill: false, tension: 0.1 },
                { label: 'High',     data: chartData.mttr['High'], borderColor: '#fd7e14', fill: false, tension: 0.1 },
                { label: 'Medium',   data: chartData.mttr['Medium'], borderColor: '#ffc107', fill: false, tension: 0.1 },
                { label: 'Low',      data: chartData.mttr['Low'], borderColor: '#198754', fill: false, tension: 0.1 }
            ];
            renderLineChart('mttrChart', timeLabels, datasetsMTTR);
        }

        // 6. Incidents by channel - Bar Chart
        if (document.getElementById('channelChart')) {
            const datasetsChannel = [
                { label: 'Email',         data: chartData.channel['Email'], backgroundColor: '#0dcaf0' },
                { label: 'Phone',         data: chartData.channel['Phone'], backgroundColor: '#fd7e14' },
                { label: 'Self-service',  data: chartData.channel['Self-service'], backgroundColor: '#6f42c1' },
                { label: 'Virtual Agent', data: chartData.channel['Virtual Agent'], backgroundColor: '#d63384' },
                { label: 'Walk-in',       data: chartData.channel['Walk-in'], backgroundColor: '#28a745' }
            ];
            renderBarChart('channelChart', timeLabels, datasetsChannel);
        }
    }

});