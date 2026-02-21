<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Predictive Analytics Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            color: #fff;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            text-align: center;
            padding: 30px 0;
            margin-bottom: 30px;
        }

        header h1 {
            font-size: 2.5rem;
            background: linear-gradient(120deg, #00d2ff, #3a7bd5);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }

        header p {
            color: #8892b0;
            font-size: 1.1rem;
        }

        /* Tabs */
        .tabs {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 12px 24px;
            border: none;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .tab-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .tab-btn.active {
            background: linear-gradient(120deg, #00d2ff, #3a7bd5);
            box-shadow: 0 5px 20px rgba(0, 210, 255, 0.4);
        }

        /* Tab Content */
        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Cards */
        .card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .card-title {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: #00d2ff;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Forms */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 8px;
            color: #8892b0;
            font-size: 0.9rem;
        }

        input, select {
            padding: 12px 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #00d2ff;
            box-shadow: 0 0 20px rgba(0, 210, 255, 0.2);
        }

        select option {
            background: #1a1a2e;
            color: #fff;
        }

        /* Buttons */
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(120deg, #00d2ff, #3a7bd5);
            color: #fff;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 210, 255, 0.4);
        }

        .btn-success {
            background: linear-gradient(120deg, #00c853, #69f0ae);
            color: #1a1a2e;
        }

        .btn-danger {
            background: linear-gradient(120deg, #ff5252, #ff1744);
            color: #fff;
        }

        .btn-warning {
            background: linear-gradient(120deg, #ffd600, #ffab00);
            color: #1a1a2e;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        /* Charts */
        .chart-container {
            position: relative;
            height: 400px;
            margin: 20px 0;
        }

        /* Results */
        .result-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .result-card {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .result-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.12);
        }

        .result-value {
            font-size: 2.5rem;
            font-weight: bold;
            background: linear-gradient(120deg, #00d2ff, #3a7bd5);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .result-label {
            color: #8892b0;
            margin-top: 10px;
        }

        /* Table */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        th {
            background: rgba(0, 210, 255, 0.1);
            color: #00d2ff;
            font-weight: 600;
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        /* Loader */
        .loader {
            display: none;
            width: 40px;
            height: 40px;
            border: 3px solid rgba(255, 255, 255, 0.1);
            border-top-color: #00d2ff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }

        .loader.active {
            display: block;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(0, 210, 255, 0.1), rgba(58, 123, 213, 0.1));
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            border: 1px solid rgba(0, 210, 255, 0.2);
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: bold;
            color: #00d2ff;
        }

        .stat-label {
            font-size: 0.85rem;
            color: #8892b0;
            margin-top: 5px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            header h1 {
                font-size: 1.8rem;
            }

            .tabs {
                flex-direction: column;
                align-items: stretch;
            }

            .tab-btn {
                text-align: center;
            }

            .chart-container {
                height: 300px;
            }
        }

        /* Print styles */
        @media print {
            body {
                background: white;
                color: black;
            }
            .tabs, .btn, .form-group {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>📊 Predictive Analytics Dashboard</h1>
            <p>Enrollment Trends • Payment Growth Analysis</p>
        </header>

        <!-- Navigation Tabs -->
        <div class="tabs">
            <button class="tab-btn active" data-tab="enrollment">📈 Enrollment</button>
            <button class="tab-btn" data-tab="payment">💰 Payment</button>
            <button class="tab-btn" data-tab="analysis">📊 Analysis</button>
            <button class="tab-btn" data-tab="historical">📋 Historical</button>
        </div>

        <!-- Enrollment Tab -->
        <div id="enrollment" class="tab-content active">
            <div class="card">
                <h2 class="card-title">📈 Enrollment Prediction</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Grade Level</label>
                        <select id="enrollmentGrade">
                            <option value="TotalOverall">Total Overall</option>
                            <option value="Nursery 1">Nursery 1</option>
                            <option value="Nursery 2">Nursery 2</option>
                            <option value="Kinder">Kinder</option>
                            <option value="Grade 1">Grade 1</option>
                            <option value="Grade 2">Grade 2</option>
                            <option value="Grade 3">Grade 3</option>
                            <option value="Grade 4">Grade 4</option>
                            <option value="Grade 5">Grade 5</option>
                            <option value="Grade 6">Grade 6</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Forecast Years</label>
                        <input type="number" id="enrollmentYears" value="5" min="1" max="20">
                    </div>
                </div>
                <button class="btn btn-primary" onclick="predictEnrollment()">🔮 Predict Enrollment</button>
                <div class="loader" id="enrollmentLoader"></div>
                <div class="chart-container">
                    <canvas id="enrollmentChart"></canvas>
                </div>
                <div class="result-grid" id="enrollmentResults"></div>
                <div class="btn-group">
                    <button class="btn btn-success" onclick="downloadPDF('enrollment')">📄 Download PDF</button>
                    <button class="btn btn-warning" onclick="downloadCSV('enrollment')">📊 Download CSV</button>
                </div>
            </div>
        </div>

        <!-- Payment Tab -->
        <div id="payment" class="tab-content">
            <div class="card">
                <h2 class="card-title">💰 Payment Growth Prediction</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Forecast Years</label>
                        <input type="number" id="paymentYears" value="5" min="1" max="20">
                    </div>
                </div>
                <button class="btn btn-primary" onclick="predictPayment()">🔮 Predict Payment</button>
                <div class="loader" id="paymentLoader"></div>
                <div class="chart-container">
                    <canvas id="paymentChart"></canvas>
                </div>
                <div class="result-grid" id="paymentResults"></div>
                <div class="btn-group">
                    <button class="btn btn-success" onclick="downloadPDF('payment')">📄 Download PDF</button>
                    <button class="btn btn-warning" onclick="downloadCSV('payment')">📊 Download CSV</button>
                </div>
            </div>
        </div>

        <!-- Analysis Tab -->
        <div id="analysis" class="tab-content">
            <div class="card">
                <h2 class="card-title">📊 Enrollment Analysis - Most & Least Enrolled</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Select Year (Leave empty for all)</label>
                        <select id="analysisYear">
                            <option value="">All Years</option>
                        </select>
                    </div>
                </div>
                <button class="btn btn-primary" onclick="loadAnalysis()">📊 Analyze</button>
                <div class="loader" id="analysisLoader"></div>
                <div class="stats-grid" id="analysisStats"></div>
                <div class="chart-container">
                    <canvas id="analysisChart"></canvas>
                </div>
                <div class="table-container" id="analysisTable"></div>
                <div class="btn-group">
                    <button class="btn btn-success" onclick="downloadPDF('analysis')">📄 Download PDF</button>
                    <button class="btn btn-warning" onclick="downloadCSV('analysis')">📊 Download CSV</button>
                </div>
            </div>
        </div>

        <!-- Historical Tab -->
        <div id="historical" class="tab-content">
            <div class="card">
                <h2 class="card-title">📋 Historical Data</h2>
                <button class="btn btn-primary" onclick="loadHistorical()">🔄 Load Data</button>
                <div class="loader" id="historicalLoader"></div>
                <div class="chart-container">
                    <canvas id="historicalChart"></canvas>
                </div>
                <div class="table-container" id="historicalTable"></div>
                <div class="btn-group">
                    <button class="btn btn-success" onclick="downloadPDF('historical')">📄 Download PDF</button>
                    <button class="btn btn-warning" onclick="downloadCSV('historical')">📊 Download CSV</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // API Base URL - Flask API server
        const API_BASE = 'http://localhost:5000/api';
        
        // Store data for exports
        let currentData = {
            enrollment: null,
            payment: null,
            analysis: null,
            historical: null
        };

        // Charts
        let charts = {
            enrollment: null,
            payment: null,
            analysis: null,
            historical: null
        };

        // Tab switching
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                btn.classList.add('active');
                document.getElementById(btn.dataset.tab).classList.add('active');
            });
        });

        // API Helper
        async function apiCall(endpoint, method = 'GET', body = null) {
            const options = {
                method,
                headers: { 'Content-Type': 'application/json' }
            };
            if (body) options.body = JSON.stringify(body);
            
            const response = await fetch(`${API_BASE}${endpoint}`, options);
            return await response.json();
        }

        // Enrollment Prediction
        async function predictEnrollment() {
            const loader = document.getElementById('enrollmentLoader');
            loader.classList.add('active');
            
            try {
                const grade = document.getElementById('enrollmentGrade').value;
                const years = parseInt(document.getElementById('enrollmentYears').value);
                const startYear = new Date().getFullYear() + 1;
                
                // Get historical data first
                const historical = await apiCall('/historical');
                const forecastResp = await apiCall(`/forecast?grade=${encodeURIComponent(grade)}&years=${years}&start_year=${startYear}`);
                
                if (forecastResp.status === 'success') {
                    // Convert Flask response to expected format
                    const forecast = forecastResp.forecast.map(f => ({
                        year: f.year,
                        predicted: f.prediction,
                        lower: f.lower_bound,
                        upper: f.upper_bound
                    }));
                    currentData.enrollment = { historical: historical.data, forecast, grade };
                    renderEnrollmentChart(historical.data, forecast, grade);
                    renderEnrollmentResults(forecast);
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
            
            loader.classList.remove('active');
        }

        function renderEnrollmentChart(historical, forecast, grade) {
            const ctx = document.getElementById('enrollmentChart').getContext('2d');
            
            if (charts.enrollment) charts.enrollment.destroy();
            
            const histLabels = historical.map(d => d.Year);
            const histValues = historical.map(d => d[grade] || d.TotalOverall);
            const forecastLabels = forecast.map(d => d.year);
            const forecastValues = forecast.map(d => d.predicted);
            const forecastLower = forecast.map(d => d.lower);
            const forecastUpper = forecast.map(d => d.upper);
            
            charts.enrollment = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: [...histLabels, ...forecastLabels],
                    datasets: [
                        {
                            label: 'Historical',
                            data: [...histValues, ...Array(forecastLabels.length).fill(null)],
                            borderColor: '#00d2ff',
                            backgroundColor: 'rgba(0, 210, 255, 0.1)',
                            fill: true,
                            tension: 0.4
                        },
                        {
                            label: 'Forecast',
                            data: [...Array(histLabels.length - 1).fill(null), histValues[histValues.length - 1], ...forecastValues],
                            borderColor: '#ff6384',
                            borderDash: [5, 5],
                            tension: 0.4
                        },
                        {
                            label: 'Upper Bound',
                            data: [...Array(histLabels.length - 1).fill(null), histValues[histValues.length - 1], ...forecastUpper],
                            borderColor: 'rgba(255, 99, 132, 0.3)',
                            borderDash: [2, 2],
                            fill: false
                        },
                        {
                            label: 'Lower Bound',
                            data: [...Array(histLabels.length - 1).fill(null), histValues[histValues.length - 1], ...forecastLower],
                            borderColor: 'rgba(255, 99, 132, 0.3)',
                            borderDash: [2, 2],
                            fill: '-1',
                            backgroundColor: 'rgba(255, 99, 132, 0.1)'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: `${grade} Enrollment Forecast`,
                            color: '#fff',
                            font: { size: 18 }
                        },
                        legend: {
                            labels: { color: '#fff' }
                        }
                    },
                    scales: {
                        x: {
                            ticks: { color: '#8892b0' },
                            grid: { color: 'rgba(255, 255, 255, 0.1)' }
                        },
                        y: {
                            ticks: { color: '#8892b0' },
                            grid: { color: 'rgba(255, 255, 255, 0.1)' }
                        }
                    }
                }
            });
        }

        function renderEnrollmentResults(forecast) {
            const container = document.getElementById('enrollmentResults');
            const lastYear = forecast[forecast.length - 1];
            const firstYear = forecast[0];
            const growth = ((lastYear.predicted - firstYear.predicted) / firstYear.predicted * 100).toFixed(1);
            
            container.innerHTML = `
                <div class="result-card">
                    <div class="result-value">${firstYear.predicted}</div>
                    <div class="result-label">Predicted ${firstYear.year}</div>
                </div>
                <div class="result-card">
                    <div class="result-value">${lastYear.predicted}</div>
                    <div class="result-label">Predicted ${lastYear.year}</div>
                </div>
                <div class="result-card">
                    <div class="result-value">${growth}%</div>
                    <div class="result-label">Total Growth</div>
                </div>
            `;
        }

        // Payment Prediction
        async function predictPayment() {
            const loader = document.getElementById('paymentLoader');
            loader.classList.add('active');
            
            try {
                const years = parseInt(document.getElementById('paymentYears').value);
                
                const historical = await apiCall('/historical');
                const forecastResp = await apiCall(`/payment/forecast?years=${years}`);
                
                if (forecastResp.status === 'success') {
                    // Convert Flask response to expected format
                    const forecast = forecastResp.forecast.map(f => ({
                        year: f.year,
                        predicted: f.prediction,
                        lower: f.lower_bound,
                        upper: f.upper_bound
                    }));
                    currentData.payment = { historical: historical.data, forecast };
                    renderPaymentChart(historical.data, forecast);
                    renderPaymentResults(forecast);
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
            
            loader.classList.remove('active');
        }

        function renderPaymentChart(historical, forecast) {
            const ctx = document.getElementById('paymentChart').getContext('2d');
            
            if (charts.payment) charts.payment.destroy();
            
            const histLabels = historical.map(d => d.Year);
            const histValues = historical.map(d => d.Total_Payment / 1000);
            const forecastLabels = forecast.map(d => d.year);
            const forecastValues = forecast.map(d => d.predicted / 1000);
            
            charts.payment = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: [...histLabels, ...forecastLabels],
                    datasets: [
                        {
                            label: 'Historical Payment (₱ Thousands)',
                            data: [...histValues, ...Array(forecastLabels.length).fill(null)],
                            borderColor: '#4caf50',
                            backgroundColor: 'rgba(76, 175, 80, 0.1)',
                            fill: true,
                            tension: 0.4
                        },
                        {
                            label: 'Forecast Payment (₱ Thousands)',
                            data: [...Array(histLabels.length - 1).fill(null), histValues[histValues.length - 1], ...forecastValues],
                            borderColor: '#ffc107',
                            borderDash: [5, 5],
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Payment Revenue Forecast',
                            color: '#fff',
                            font: { size: 18 }
                        },
                        legend: {
                            labels: { color: '#fff' }
                        }
                    },
                    scales: {
                        x: {
                            ticks: { color: '#8892b0' },
                            grid: { color: 'rgba(255, 255, 255, 0.1)' }
                        },
                        y: {
                            ticks: { color: '#8892b0' },
                            grid: { color: 'rgba(255, 255, 255, 0.1)' }
                        }
                    }
                }
            });
        }

        function renderPaymentResults(forecast) {
            const container = document.getElementById('paymentResults');
            const lastYear = forecast[forecast.length - 1];
            const firstYear = forecast[0];
            const growth = ((lastYear.predicted - firstYear.predicted) / firstYear.predicted * 100).toFixed(1);
            
            container.innerHTML = `
                <div class="result-card">
                    <div class="result-value">₱${(firstYear.predicted / 1000).toFixed(1)}K</div>
                    <div class="result-label">Predicted ${firstYear.year}</div>
                </div>
                <div class="result-card">
                    <div class="result-value">₱${(lastYear.predicted / 1000).toFixed(1)}K</div>
                    <div class="result-label">Predicted ${lastYear.year}</div>
                </div>
                <div class="result-card">
                    <div class="result-value">${growth}%</div>
                    <div class="result-label">Total Growth</div>
                </div>
            `;
        }

        // Analysis
        async function loadAnalysis() {
            const loader = document.getElementById('analysisLoader');
            loader.classList.add('active');
            
            try {
                // Use the correct Flask endpoint
                const result = await apiCall('/analysis/minmax');
                if (result.status === 'success') {
                    currentData.analysis = result.analysis;
                    renderAnalysisStats(result.analysis);
                    renderAnalysisChart(result.analysis);
                    renderAnalysisTable(result.analysis);
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
            loader.classList.remove('active');
        }

        function renderAnalysisStats(analysis) {
            const container = document.getElementById('analysisStats');
            if (!analysis || analysis.length === 0) {
                container.innerHTML = '<p>No data available</p>';
                return;
            }
            // Show max/min for Total Overall
            const total = analysis.find(a => a.grade === 'Total Overall');
            container.innerHTML = `
                <div class="stat-card">
                    <div class="stat-value">${total ? total.max_year : '-'}</div>
                    <div class="stat-label">Max Year (Total)</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">${total ? total.max_value : '-'}</div>
                    <div class="stat-label">Max Students (Total)</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">${total ? total.min_year : '-'}</div>
                    <div class="stat-label">Min Year (Total)</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">${total ? total.min_value : '-'}</div>
                    <div class="stat-label">Min Students (Total)</div>
                </div>
            `;
        }

        function renderAnalysisChart(analysis) {
            const ctx = document.getElementById('analysisChart').getContext('2d');
            
            if (charts.analysis) charts.analysis.destroy();
            
            // Bar chart: max and min per grade
            const grades = analysis.filter(a => a.grade !== 'Total Overall').map(a => a.grade);
            const maxValues = analysis.filter(a => a.grade !== 'Total Overall').map(a => a.max_value);
            const minValues = analysis.filter(a => a.grade !== 'Total Overall').map(a => a.min_value);
            const colors = ['#e74c3c', '#3498db', '#2ecc71', '#f1c40f', '#9b59b6', '#1abc9c', '#e67e22', '#34495e', '#95a5a6'];
            charts.analysis = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: grades,
                    datasets: [
                        {
                            label: 'Max Enrollment',
                            data: maxValues,
                            backgroundColor: colors,
                        },
                        {
                            label: 'Min Enrollment',
                            data: minValues,
                            backgroundColor: colors.map(c => c + '88'),
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Max/Min Enrollment by Grade',
                            color: '#fff',
                            font: { size: 18 }
                        },
                        legend: {
                            position: 'top',
                            labels: { color: '#fff', font: { size: 10 } }
                        }
                    },
                    scales: {
                        x: {
                            ticks: { color: '#8892b0' },
                            grid: { color: 'rgba(255, 255, 255, 0.1)' }
                        },
                        y: {
                            ticks: { color: '#8892b0' },
                            grid: { color: 'rgba(255, 255, 255, 0.1)' }
                        }
                    }
                }
            });
        }

        function renderAnalysisTable(analysis) {
            const container = document.getElementById('analysisTable');
            
            let html = `
                <table>
                    <thead>
                        <tr>
                            <th>Grade</th>
                            <th>Max Value</th>
                            <th>Max Year</th>
                            <th>Min Value</th>
                            <th>Min Year</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            analysis.forEach(a => {
                html += `
                    <tr>
                        <td>${a.grade}</td>
                        <td>${a.max_value}</td>
                        <td>${a.max_year}</td>
                        <td>${a.min_value}</td>
                        <td>${a.min_year}</td>
                    </tr>
                `;
            });
            html += '</tbody></table>';
            container.innerHTML = html;
        }

        // Historical Data
        async function loadHistorical() {
            const loader = document.getElementById('historicalLoader');
            loader.classList.add('active');
            
            try {
                const result = await apiCall('/historical');
                
                if (result.status === 'success') {
                    currentData.historical = result.data;
                    renderHistoricalChart(result.data);
                    renderHistoricalTable(result.data);
                    populateYearSelect(result.data);
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
            
            loader.classList.remove('active');
        }

        function renderHistoricalChart(data) {
            const ctx = document.getElementById('historicalChart').getContext('2d');
            
            if (charts.historical) charts.historical.destroy();
            
            charts.historical = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.map(d => d.Year),
                    datasets: [
                        {
                            label: 'Total Enrollment',
                            data: data.map(d => d.TotalOverall),
                            borderColor: '#00d2ff',
                            backgroundColor: 'rgba(0, 210, 255, 0.1)',
                            fill: true,
                            tension: 0.4,
                            yAxisID: 'y'
                        },
                        {
                            label: 'Total Payment (₱K)',
                            data: data.map(d => d.Total_Payment / 1000),
                            borderColor: '#4caf50',
                            borderDash: [5, 5],
                            tension: 0.4,
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Historical Enrollment & Payment Data',
                            color: '#fff',
                            font: { size: 18 }
                        },
                        legend: {
                            labels: { color: '#fff' }
                        }
                    },
                    scales: {
                        x: {
                            ticks: { color: '#8892b0' },
                            grid: { color: 'rgba(255, 255, 255, 0.1)' }
                        },
                        y: {
                            type: 'linear',
                            position: 'left',
                            ticks: { color: '#00d2ff' },
                            grid: { color: 'rgba(255, 255, 255, 0.1)' },
                            title: { display: true, text: 'Students', color: '#00d2ff' }
                        },
                        y1: {
                            type: 'linear',
                            position: 'right',
                            ticks: { color: '#4caf50' },
                            grid: { drawOnChartArea: false },
                            title: { display: true, text: 'Payment (₱K)', color: '#4caf50' }
                        }
                    }
                }
            });
        }

        function renderHistoricalTable(data) {
            const container = document.getElementById('historicalTable');
            const grades = ['Nursery 1', 'Nursery 2', 'Kinder', 'Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5', 'Grade 6'];
            
            let html = `
                <table>
                    <thead>
                        <tr>
                            <th>Year</th>
                            ${grades.map(g => `<th>${g}</th>`).join('')}
                            <th>Total</th>
                            <th>Payment</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            data.slice(-20).reverse().forEach(row => {
                html += `
                    <tr>
                        <td>${row.Year}</td>
                        ${grades.map(g => `<td>${row[g]}</td>`).join('')}
                        <td><strong>${row.TotalOverall}</strong></td>
                        <td>₱${row.Total_Payment.toLocaleString()}</td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            container.innerHTML = html;
        }

        function populateYearSelect(data) {
            const select = document.getElementById('analysisYear');
            select.innerHTML = '<option value="">All Years</option>';
            data.slice(-20).reverse().forEach(row => {
                select.innerHTML += `<option value="${row.Year}">${row.Year}</option>`;
            });
        }

        // Download Functions
        function downloadPDF(type) {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            
            doc.setFontSize(20);
            doc.text('Predictive Analytics Report', 105, 20, { align: 'center' });
            doc.setFontSize(12);
            doc.text(`Generated: ${new Date().toLocaleString()}`, 105, 30, { align: 'center' });
            
            let yPos = 50;
            
            if (type === 'enrollment' && currentData.enrollment) {
                doc.setFontSize(16);
                doc.text(`Enrollment Forecast - ${currentData.enrollment.grade}`, 20, yPos);
                yPos += 15;
                
                currentData.enrollment.forecast.forEach(f => {
                    doc.setFontSize(11);
                    doc.text(`${f.year}: ${f.predicted} students (${f.lower} - ${f.upper})`, 25, yPos);
                    yPos += 8;
                });
            } else if (type === 'payment' && currentData.payment) {
                doc.setFontSize(16);
                doc.text('Payment Revenue Forecast', 20, yPos);
                yPos += 15;
                
                currentData.payment.forecast.forEach(f => {
                    doc.setFontSize(11);
                    doc.text(`${f.year}: P${f.predicted.toLocaleString()}`, 25, yPos);
                    yPos += 8;
                });
            } else if (type === 'analysis' && currentData.analysis) {
                doc.setFontSize(16);
                doc.text('Enrollment Analysis Summary', 20, yPos);
                yPos += 15;
                
                currentData.analysis.slice(-10).forEach(a => {
                    doc.setFontSize(10);
                    doc.text(`${a.year}: Most - ${a.most_enrolled.grade} (${a.most_enrolled.count}), Least - ${a.least_enrolled.grade} (${a.least_enrolled.count})`, 25, yPos);
                    yPos += 7;
                });
            } else if (type === 'historical' && currentData.historical) {
                doc.setFontSize(16);
                doc.text('Historical Data Summary', 20, yPos);
                yPos += 15;
                
                currentData.historical.slice(-15).forEach(row => {
                    doc.setFontSize(10);
                    doc.text(`${row.Year}: ${row.TotalOverall} students, P${row.Total_Payment.toLocaleString()}`, 25, yPos);
                    yPos += 6;
                });
            }
            
            doc.save(`predictive_analytics_${type}_${Date.now()}.pdf`);
        }

        function downloadCSV(type) {
            let csv = '';
            let filename = '';
            
            if (type === 'enrollment' && currentData.enrollment) {
                csv = 'Year,Predicted,Lower,Upper\n';
                currentData.enrollment.forecast.forEach(f => {
                    csv += `${f.year},${f.predicted},${f.lower},${f.upper}\n`;
                });
                filename = `enrollment_forecast_${currentData.enrollment.grade}`;
            } else if (type === 'payment' && currentData.payment) {
                csv = 'Year,Predicted,Lower,Upper\n';
                currentData.payment.forecast.forEach(f => {
                    csv += `${f.year},${f.predicted},${f.lower},${f.upper}\n`;
                });
                filename = 'payment_forecast';
            } else if (type === 'analysis' && currentData.analysis) {
                const grades = Object.keys(currentData.analysis[0].grades);
                csv = 'Year,Most Enrolled,Most Count,Least Enrolled,Least Count,Total,Payment,' + grades.join(',') + '\n';
                currentData.analysis.forEach(a => {
                    const gradeValues = grades.map(g => a.grades[g] || 0).join(',');
                    csv += `${a.year},${a.most_enrolled.grade},${a.most_enrolled.count},${a.least_enrolled.grade},${a.least_enrolled.count},${a.total},${a.payment},${gradeValues}\n`;
                });
                filename = 'enrollment_analysis';
            } else if (type === 'historical' && currentData.historical) {
                const keys = Object.keys(currentData.historical[0]);
                csv = keys.join(',') + '\n';
                currentData.historical.forEach(row => {
                    csv += keys.map(k => row[k]).join(',') + '\n';
                });
                filename = 'historical_data';
            }
            
            if (csv) {
                const blob = new Blob([csv], { type: 'text/csv' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `${filename}_${Date.now()}.csv`;
                a.click();
            }
        }

        // Load historical data on page load
        document.addEventListener('DOMContentLoaded', () => {
            loadHistorical();
        });
    </script>
</body>
</html>
