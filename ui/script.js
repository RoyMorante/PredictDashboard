// ============================================
// School Enrollment Prediction System - JavaScript
// ============================================

// API Base URL - Change this to your Flask API URL
const API_BASE_URL = 'http://localhost:5000';

// Grade columns for consistent ordering
const GRADE_COLUMNS = ['Nursery 1', 'Nursery 2', 'Kinder', 'Grade 1', 'Grade 2', 
                       'Grade 3', 'Grade 4', 'Grade 5', 'Grade 6'];

// Chart instance
let forecastChart = null;
let trendLineChart = null;
let gradeBarChart = null;
let distributionPieChart = null;
let growthChart = null;

// Store data for reports
let analysisData = null;
let historicalData = null;
let forecastAnalysisData = null;
let trendsData = null;

// ============================================
// Tab Navigation
// ============================================
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        // Remove active class from all tabs and content
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        
        // Add active class to clicked tab and corresponding content
        btn.classList.add('active');
        document.getElementById(btn.dataset.tab).classList.add('active');
    });
});

// ============================================
// Loading Functions
// ============================================
function showLoading() {
    document.getElementById('loading').classList.remove('hidden');
}

function hideLoading() {
    document.getElementById('loading').classList.add('hidden');
}

// ============================================
// API Helper Function
// ============================================
async function fetchAPI(endpoint) {
    try {
        const response = await fetch(`${API_BASE_URL}${endpoint}`);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return await response.json();
    } catch (error) {
        console.error('API Error:', error);
        alert('Error connecting to the API. Make sure the Flask API is running on localhost:5000');
        throw error;
    }
}

// ============================================
// Single Year Prediction
// ============================================
document.getElementById('btn-predict').addEventListener('click', async () => {
    const year = document.getElementById('predict-year').value;
    
    if (!year || year < 2027) {
        alert('Please enter a valid year (2027 or later)');
        return;
    }
    
    showLoading();
    
    try {
        const data = await fetchAPI(`/api/predict/all?year=${year}`);
        
        if (data.status === 'success') {
            displayPredictionResult(data);
        } else {
            alert('Error: ' + data.message);
        }
    } catch (error) {
        console.error('Prediction error:', error);
    } finally {
        hideLoading();
    }
});

function displayPredictionResult(data) {
    const resultContainer = document.getElementById('predict-result');
    const resultYear = document.getElementById('result-year');
    const totalEnrollment = document.getElementById('total-enrollment');
    const tableBody = document.getElementById('predict-table-body');
    
    resultYear.textContent = data.year;
    totalEnrollment.textContent = data.total_enrollment;
    
    tableBody.innerHTML = '';
    
    GRADE_COLUMNS.forEach(grade => {
        if (data.predictions[grade]) {
            const pred = data.predictions[grade];
            const row = document.createElement('tr');
            row.innerHTML = `
                <td><strong>${grade}</strong></td>
                <td style="color: #00ff88; font-weight: 600;">${pred.prediction}</td>
                <td style="color: #ff6b6b;">${pred.lower_bound}</td>
                <td style="color: #54a0ff;">${pred.upper_bound}</td>
            `;
            tableBody.appendChild(row);
        }
    });
    
    resultContainer.classList.remove('hidden');
}

// ============================================
// Multi-Year Forecast
// ============================================
document.getElementById('btn-forecast').addEventListener('click', async () => {
    const startYear = document.getElementById('forecast-start').value;
    const years = document.getElementById('forecast-years').value;
    
    if (!startYear || startYear < 2027) {
        alert('Please enter a valid start year (2027 or later)');
        return;
    }
    
    showLoading();
    
    try {
        const data = await fetchAPI(`/api/forecast/all?start_year=${startYear}&years=${years}`);
        
        if (data.status === 'success') {
            displayForecastResult(data);
            createForecastChart(data);
        } else {
            alert('Error: ' + data.message);
        }
    } catch (error) {
        console.error('Forecast error:', error);
    } finally {
        hideLoading();
    }
});

function displayForecastResult(data) {
    const resultContainer = document.getElementById('forecast-result');
    const headerRow = document.getElementById('forecast-header');
    const tableBody = document.getElementById('forecast-table-body');
    
    // Create header
    headerRow.innerHTML = `
        <tr>
            <th>Year</th>
            ${GRADE_COLUMNS.map(g => `<th>${g}</th>`).join('')}
            <th>Total</th>
        </tr>
    `;
    
    // Create rows
    tableBody.innerHTML = '';
    data.forecast.forEach(row => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><strong>${row.year}</strong></td>
            ${GRADE_COLUMNS.map(g => `<td>${row[g] || '-'}</td>`).join('')}
            <td style="color: #00ff88; font-weight: 600;">${row.TotalOverall}</td>
        `;
        tableBody.appendChild(tr);
    });
    
    resultContainer.classList.remove('hidden');
}

function createForecastChart(data) {
    const ctx = document.getElementById('forecast-chart').getContext('2d');
    
    // Destroy existing chart if exists
    if (forecastChart) {
        forecastChart.destroy();
    }
    
    // Prepare data for chart
    const years = data.forecast.map(d => d.year);
    const totals = data.forecast.map(d => d.TotalOverall);
    
    // Create datasets for each grade
    const colors = [
        '#ff6b6b', '#feca57', '#48dbfb', '#ff9ff3', '#54a0ff',
        '#5f27cd', '#00d2d3', '#ff9f43', '#1dd1a1'
    ];
    
    const datasets = GRADE_COLUMNS.map((grade, idx) => ({
        label: grade,
        data: data.forecast.map(d => d[grade] || 0),
        borderColor: colors[idx],
        backgroundColor: colors[idx] + '20',
        tension: 0.4,
        fill: false
    }));
    
    // Add total line
    datasets.push({
        label: 'Total Enrollment',
        data: totals,
        borderColor: '#00ff88',
        backgroundColor: '#00ff8820',
        borderWidth: 3,
        tension: 0.4,
        fill: false
    });
    
    forecastChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: years,
            datasets: datasets
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#fff',
                        padding: 15,
                        usePointStyle: true
                    }
                },
                title: {
                    display: true,
                    text: 'Enrollment Forecast by Grade',
                    color: '#00d9ff',
                    font: {
                        size: 16,
                        weight: 'bold'
                    }
                }
            },
            scales: {
                x: {
                    ticks: { color: '#fff' },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                },
                y: {
                    ticks: { color: '#fff' },
                    grid: { color: 'rgba(255,255,255,0.1)' },
                    title: {
                        display: true,
                        text: 'Number of Students',
                        color: '#fff'
                    }
                }
            }
        }
    });
}

// ============================================
// Historical Data
// ============================================
document.getElementById('btn-historical').addEventListener('click', async () => {
    showLoading();
    
    try {
        const data = await fetchAPI('/api/historical');
        
        if (data.status === 'success') {
            displayHistoricalData(data);
        } else {
            alert('Error: ' + data.message);
        }
    } catch (error) {
        console.error('Historical data error:', error);
    } finally {
        hideLoading();
    }
});

function displayHistoricalData(data) {
    const resultContainer = document.getElementById('historical-result');
    const headerRow = document.getElementById('historical-header');
    const tableBody = document.getElementById('historical-table-body');
    
    // Store data for reports
    historicalData = data.data;
    
    // Create header
    headerRow.innerHTML = `
        <tr>
            <th>Year</th>
            ${GRADE_COLUMNS.map(g => `<th>${g}</th>`).join('')}
            <th>Total</th>
        </tr>
    `;
    
    // Create rows
    tableBody.innerHTML = '';
    data.data.forEach(row => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><strong>${row.Year}</strong></td>
            ${GRADE_COLUMNS.map(g => `<td>${row[g] || '-'}</td>`).join('')}
            <td style="color: #00ff88; font-weight: 600;">${row.TotalOverall}</td>
        `;
        tableBody.appendChild(tr);
    });
    
    resultContainer.classList.remove('hidden');
}

// ============================================
// Initialize
// ============================================
document.addEventListener('DOMContentLoaded', () => {
    console.log('School Enrollment Prediction System loaded');
    console.log('API URL:', API_BASE_URL);
});

// ============================================
// Historical Analysis - Most/Least Enrolled
// ============================================
document.getElementById('btn-historical-analysis').addEventListener('click', async () => {
    showLoading();
    
    try {
        const data = await fetchAPI('/api/analysis/minmax');
        
        if (data.status === 'success') {
            displayHistoricalAnalysis(data);
        } else {
            alert('Error: ' + data.message);
        }
    } catch (error) {
        console.error('Analysis error:', error);
    } finally {
        hideLoading();
    }
});

function displayHistoricalAnalysis(data) {
    const resultContainer = document.getElementById('analysis-result');
    const tableBody = document.getElementById('analysis-table-body');
    
    // Hide other analysis results
    document.getElementById('forecast-analysis-result').classList.add('hidden');
    document.getElementById('trends-result').classList.add('hidden');
    document.getElementById('charts-section').classList.add('hidden');
    
    // Store data for reports
    analysisData = data;
    
    tableBody.innerHTML = '';
    
    data.analysis.forEach(row => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><strong>${row.year}</strong></td>
            <td>${row.total_enrollment}</td>
            <td class="most-enrolled"><i class="fas fa-arrow-up"></i> ${row.most_enrolled.grade}</td>
            <td class="highlight-most">${row.most_enrolled.count}</td>
            <td class="least-enrolled"><i class="fas fa-arrow-down"></i> ${row.least_enrolled.grade}</td>
            <td class="highlight-least">${row.least_enrolled.count}</td>
        `;
        tableBody.appendChild(tr);
    });
    
    resultContainer.classList.remove('hidden');
}

// ============================================
// Forecast Analysis - Predicted Most/Least
// ============================================
document.getElementById('btn-forecast-analysis').addEventListener('click', async () => {
    showLoading();
    
    try {
        const data = await fetchAPI('/api/forecast/minmax?years=10&start_year=2027');
        
        if (data.status === 'success') {
            displayForecastAnalysis(data);
        } else {
            alert('Error: ' + data.message);
        }
    } catch (error) {
        console.error('Forecast analysis error:', error);
    } finally {
        hideLoading();
    }
});

function displayForecastAnalysis(data) {
    const resultContainer = document.getElementById('forecast-analysis-result');
    const tableBody = document.getElementById('forecast-analysis-table-body');
    
    // Hide other analysis results
    document.getElementById('analysis-result').classList.add('hidden');
    document.getElementById('trends-result').classList.add('hidden');
    document.getElementById('charts-section').classList.add('hidden');
    
    // Store data for reports
    forecastAnalysisData = data;
    
    tableBody.innerHTML = '';
    
    data.forecast_analysis.forEach(row => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><strong>${row.year}</strong></td>
            <td>${row.predicted_total}</td>
            <td class="most-enrolled"><i class="fas fa-arrow-up"></i> ${row.most_enrolled.grade}</td>
            <td class="highlight-most">${row.most_enrolled.predicted_count}</td>
            <td class="least-enrolled"><i class="fas fa-arrow-down"></i> ${row.least_enrolled.grade}</td>
            <td class="highlight-least">${row.least_enrolled.predicted_count}</td>
        `;
        tableBody.appendChild(tr);
    });
    
    resultContainer.classList.remove('hidden');
}

// ============================================
// Growth Trends Analysis
// ============================================
document.getElementById('btn-trends').addEventListener('click', async () => {
    showLoading();
    
    try {
        const data = await fetchAPI('/api/analysis/trends');
        
        if (data.status === 'success') {
            displayTrendsAnalysis(data);
        } else {
            alert('Error: ' + data.message);
        }
    } catch (error) {
        console.error('Trends error:', error);
    } finally {
        hideLoading();
    }
});

function displayTrendsAnalysis(data) {
    const resultContainer = document.getElementById('trends-result');
    const tableBody = document.getElementById('trends-table-body');
    
    // Hide other analysis results
    document.getElementById('analysis-result').classList.add('hidden');
    document.getElementById('forecast-analysis-result').classList.add('hidden');
    
    // Store data for reports
    trendsData = data;
    
    // Update overall trend
    document.getElementById('trend-start-year').textContent = data.overall_trend.start_year;
    document.getElementById('trend-end-year').textContent = data.overall_trend.end_year;
    document.getElementById('trend-start-total').textContent = data.overall_trend.start_total;
    document.getElementById('trend-end-total').textContent = data.overall_trend.end_total;
    document.getElementById('trend-growth').textContent = `+${data.overall_trend.total_growth_percent}%`;
    
    // Update grade trends table
    tableBody.innerHTML = '';
    
    GRADE_COLUMNS.forEach(grade => {
        const trend = data.grade_trends[grade];
        const growthClass = trend.total_growth_percent >= 0 ? 'positive' : 'negative';
        const growthPrefix = trend.total_growth_percent >= 0 ? '+' : '';
        
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><strong>${grade}</strong></td>
            <td>${trend.start_value}</td>
            <td>${trend.end_value}</td>
            <td class="${growthClass}">${growthPrefix}${trend.total_growth_percent}%</td>
            <td>${growthPrefix}${trend.avg_yearly_growth_percent}%</td>
            <td>${trend.min_enrollment}</td>
            <td>${trend.max_enrollment}</td>
            <td>${trend.average}</td>
        `;
        tableBody.appendChild(tr);
    });
    
    resultContainer.classList.remove('hidden');
    
    // Create interactive charts
    createInteractiveCharts(data);
}

// ============================================
// Interactive Charts
// ============================================
async function createInteractiveCharts(trendsData) {
    // First, load historical data if not already loaded
    if (!historicalData) {
        try {
            const data = await fetchAPI('/api/historical');
            if (data.status === 'success') {
                historicalData = data.data;
            }
        } catch (error) {
            console.error('Failed to load historical data for charts:', error);
            return;
        }
    }
    
    const chartsSection = document.getElementById('charts-section');
    chartsSection.classList.remove('hidden');
    
    // Create Trend Line Chart
    createTrendLineChart(historicalData);
    
    // Create Grade Bar Chart (latest year comparison)
    createGradeBarChart(historicalData);
    
    // Create Distribution Pie Chart
    createDistributionPieChart(historicalData);
    
    // Create Growth Rate Chart
    createGrowthChart(trendsData);
}

function createTrendLineChart(data) {
    const ctx = document.getElementById('trend-line-chart').getContext('2d');
    
    if (trendLineChart) {
        trendLineChart.destroy();
    }
    
    const years = data.map(d => d.Year);
    const totals = data.map(d => d.TotalOverall);
    
    trendLineChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: years,
            datasets: [{
                label: 'Total Enrollment',
                data: totals,
                borderColor: '#00ff88',
                backgroundColor: 'rgba(0, 255, 136, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#00ff88',
                pointBorderColor: '#fff',
                pointRadius: 3,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            interaction: {
                intersect: false,
                mode: 'index'
            },
            plugins: {
                legend: {
                    display: true,
                    labels: { color: '#fff' }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#00d9ff',
                    bodyColor: '#fff',
                    borderColor: '#00d9ff',
                    borderWidth: 1
                }
            },
            scales: {
                x: {
                    ticks: { color: '#fff', maxTicksLimit: 10 },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                },
                y: {
                    ticks: { color: '#fff' },
                    grid: { color: 'rgba(255,255,255,0.1)' },
                    title: {
                        display: true,
                        text: 'Students',
                        color: '#fff'
                    }
                }
            }
        }
    });
}

function createGradeBarChart(data) {
    const ctx = document.getElementById('grade-bar-chart').getContext('2d');
    
    if (gradeBarChart) {
        gradeBarChart.destroy();
    }
    
    // Get latest year data
    const latestYear = data[data.length - 1];
    const values = GRADE_COLUMNS.map(grade => latestYear[grade] || 0);
    
    const colors = [
        '#ff6b6b', '#feca57', '#48dbfb', '#ff9ff3', '#54a0ff',
        '#5f27cd', '#00d2d3', '#ff9f43', '#1dd1a1'
    ];
    
    gradeBarChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: GRADE_COLUMNS,
            datasets: [{
                label: `Enrollment ${latestYear.Year}`,
                data: values,
                backgroundColor: colors.map(c => c + '80'),
                borderColor: colors,
                borderWidth: 2,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    labels: { color: '#fff' }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#00d9ff',
                    bodyColor: '#fff'
                }
            },
            scales: {
                x: {
                    ticks: { color: '#fff', font: { size: 10 } },
                    grid: { display: false }
                },
                y: {
                    ticks: { color: '#fff' },
                    grid: { color: 'rgba(255,255,255,0.1)' },
                    title: {
                        display: true,
                        text: 'Students',
                        color: '#fff'
                    }
                }
            }
        }
    });
}

function createDistributionPieChart(data) {
    const ctx = document.getElementById('distribution-pie-chart').getContext('2d');
    
    if (distributionPieChart) {
        distributionPieChart.destroy();
    }
    
    // Get latest year data
    const latestYear = data[data.length - 1];
    const values = GRADE_COLUMNS.map(grade => latestYear[grade] || 0);
    
    const colors = [
        '#ff6b6b', '#feca57', '#48dbfb', '#ff9ff3', '#54a0ff',
        '#5f27cd', '#00d2d3', '#ff9f43', '#1dd1a1'
    ];
    
    distributionPieChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: GRADE_COLUMNS,
            datasets: [{
                data: values,
                backgroundColor: colors,
                borderColor: '#1a1a2e',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'right',
                    labels: { 
                        color: '#fff',
                        font: { size: 10 },
                        padding: 8
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#00d9ff',
                    bodyColor: '#fff',
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.raw / total) * 100).toFixed(1);
                            return `${context.label}: ${context.raw} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

function createGrowthChart(trendsData) {
    const ctx = document.getElementById('growth-chart').getContext('2d');
    
    if (growthChart) {
        growthChart.destroy();
    }
    
    const growthValues = GRADE_COLUMNS.map(grade => trendsData.grade_trends[grade].total_growth_percent);
    
    const colors = growthValues.map(v => v >= 0 ? '#00ff88' : '#ff6b6b');
    const bgColors = growthValues.map(v => v >= 0 ? 'rgba(0, 255, 136, 0.6)' : 'rgba(255, 107, 107, 0.6)');
    
    growthChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: GRADE_COLUMNS,
            datasets: [{
                label: 'Growth %',
                data: growthValues,
                backgroundColor: bgColors,
                borderColor: colors,
                borderWidth: 2,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            indexAxis: 'y',
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#00d9ff',
                    bodyColor: '#fff',
                    callbacks: {
                        label: function(context) {
                            return `Growth: ${context.raw}%`;
                        }
                    }
                }
            },
            scales: {
                x: {
                    ticks: { color: '#fff' },
                    grid: { color: 'rgba(255,255,255,0.1)' },
                    title: {
                        display: true,
                        text: 'Growth %',
                        color: '#fff'
                    }
                },
                y: {
                    ticks: { color: '#fff', font: { size: 10 } },
                    grid: { display: false }
                }
            }
        }
    });
}

// ============================================
// PDF Report Generation
// ============================================
document.getElementById('btn-download-pdf').addEventListener('click', async () => {
    showLoading();
    
    try {
        // Load all required data
        if (!historicalData) {
            const data = await fetchAPI('/api/historical');
            if (data.status === 'success') {
                historicalData = data.data;
            }
        }
        
        if (!trendsData) {
            const data = await fetchAPI('/api/analysis/trends');
            if (data.status === 'success') {
                trendsData = data;
            }
        }
        
        if (!forecastAnalysisData) {
            const data = await fetchAPI('/api/forecast/minmax?years=10&start_year=2027');
            if (data.status === 'success') {
                forecastAnalysisData = data;
            }
        }
        
        generatePDFReport();
        showToast('PDF Report Downloaded Successfully!');
    } catch (error) {
        console.error('PDF generation error:', error);
        alert('Error generating PDF. Please try again.');
    } finally {
        hideLoading();
    }
});

function generatePDFReport() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    
    // Title
    doc.setFontSize(20);
    doc.setTextColor(0, 100, 150);
    doc.text('School Enrollment Prediction Report', 105, 20, { align: 'center' });
    
    // Subtitle
    doc.setFontSize(12);
    doc.setTextColor(100, 100, 100);
    doc.text(`Generated on ${new Date().toLocaleDateString()}`, 105, 30, { align: 'center' });
    
    let yPos = 45;
    
    // Section 1: Overall Summary
    doc.setFontSize(14);
    doc.setTextColor(0, 50, 100);
    doc.text('1. Overall Enrollment Summary', 14, yPos);
    yPos += 10;
    
    if (trendsData) {
        doc.setFontSize(10);
        doc.setTextColor(0, 0, 0);
        doc.text(`Data Period: ${trendsData.overall_trend.start_year} - ${trendsData.overall_trend.end_year}`, 14, yPos);
        yPos += 6;
        doc.text(`Starting Enrollment: ${trendsData.overall_trend.start_total} students`, 14, yPos);
        yPos += 6;
        doc.text(`Ending Enrollment: ${trendsData.overall_trend.end_total} students`, 14, yPos);
        yPos += 6;
        doc.text(`Total Growth: ${trendsData.overall_trend.total_growth_percent}%`, 14, yPos);
        yPos += 15;
    }
    
    // Section 2: Growth Trends by Grade
    doc.setFontSize(14);
    doc.setTextColor(0, 50, 100);
    doc.text('2. Growth Trends by Grade Level', 14, yPos);
    yPos += 10;
    
    if (trendsData) {
        const gradeTableData = GRADE_COLUMNS.map(grade => {
            const t = trendsData.grade_trends[grade];
            return [grade, t.start_value, t.end_value, `${t.total_growth_percent}%`, t.average];
        });
        
        doc.autoTable({
            startY: yPos,
            head: [['Grade', 'Start', 'End', 'Growth %', 'Average']],
            body: gradeTableData,
            theme: 'striped',
            headStyles: { fillColor: [0, 100, 150] },
            styles: { fontSize: 9 }
        });
        
        yPos = doc.lastAutoTable.finalY + 15;
    }
    
    // Section 3: Future Predictions
    doc.setFontSize(14);
    doc.setTextColor(0, 50, 100);
    doc.text('3. Future Enrollment Predictions (2027-2036)', 14, yPos);
    yPos += 10;
    
    if (forecastAnalysisData) {
        const forecastTableData = forecastAnalysisData.forecast_analysis.map(row => [
            row.year,
            row.predicted_total,
            row.most_enrolled.grade,
            row.most_enrolled.predicted_count,
            row.least_enrolled.grade,
            row.least_enrolled.predicted_count
        ]);
        
        doc.autoTable({
            startY: yPos,
            head: [['Year', 'Total', 'Highest Grade', 'Count', 'Lowest Grade', 'Count']],
            body: forecastTableData,
            theme: 'striped',
            headStyles: { fillColor: [0, 100, 150] },
            styles: { fontSize: 9 }
        });
        
        yPos = doc.lastAutoTable.finalY + 15;
    }
    
    // Section 4: Key Insights
    if (yPos > 240) {
        doc.addPage();
        yPos = 20;
    }
    
    doc.setFontSize(14);
    doc.setTextColor(0, 50, 100);
    doc.text('4. Key Insights', 14, yPos);
    yPos += 10;
    
    doc.setFontSize(10);
    doc.setTextColor(0, 0, 0);
    
    if (trendsData) {
        // Find highest and lowest growth grades
        let highestGrowth = { grade: '', value: -Infinity };
        let lowestGrowth = { grade: '', value: Infinity };
        
        GRADE_COLUMNS.forEach(grade => {
            const growth = trendsData.grade_trends[grade].total_growth_percent;
            if (growth > highestGrowth.value) {
                highestGrowth = { grade, value: growth };
            }
            if (growth < lowestGrowth.value) {
                lowestGrowth = { grade, value: growth };
            }
        });
        
        const insights = [
            `• Highest growth grade: ${highestGrowth.grade} (${highestGrowth.value}%)`,
            `• Lowest growth grade: ${lowestGrowth.grade} (${lowestGrowth.value}%)`,
            `• Average yearly growth: ${(trendsData.overall_trend.total_growth_percent / 46).toFixed(1)}%`,
            `• Predicted enrollment continues to show steady growth`
        ];
        
        insights.forEach(insight => {
            doc.text(insight, 14, yPos);
            yPos += 7;
        });
    }
    
    // Footer
    const pageCount = doc.internal.getNumberOfPages();
    for (let i = 1; i <= pageCount; i++) {
        doc.setPage(i);
        doc.setFontSize(8);
        doc.setTextColor(128, 128, 128);
        doc.text(`Page ${i} of ${pageCount}`, 105, 290, { align: 'center' });
        doc.text('Generated by School Enrollment Prediction System', 105, 295, { align: 'center' });
    }
    
    // Save PDF
    doc.save(`Enrollment_Prediction_Report_${new Date().toISOString().split('T')[0]}.pdf`);
}

// ============================================
// CSV Export
// ============================================
document.getElementById('btn-download-csv').addEventListener('click', async () => {
    showLoading();
    
    try {
        // Load all required data
        if (!historicalData) {
            const data = await fetchAPI('/api/historical');
            if (data.status === 'success') {
                historicalData = data.data;
            }
        }
        
        if (!forecastAnalysisData) {
            const data = await fetchAPI('/api/forecast/minmax?years=10&start_year=2027');
            if (data.status === 'success') {
                forecastAnalysisData = data;
            }
        }
        
        generateCSVReport();
        showToast('CSV Data Downloaded Successfully!');
    } catch (error) {
        console.error('CSV generation error:', error);
        alert('Error generating CSV. Please try again.');
    } finally {
        hideLoading();
    }
});

function generateCSVReport() {
    let csvContent = 'data:text/csv;charset=utf-8,';
    
    // Historical Data Section
    csvContent += 'HISTORICAL ENROLLMENT DATA\n';
    csvContent += 'Year,' + GRADE_COLUMNS.join(',') + ',TotalOverall\n';
    
    if (historicalData) {
        historicalData.forEach(row => {
            csvContent += `${row.Year},`;
            csvContent += GRADE_COLUMNS.map(g => row[g] || 0).join(',');
            csvContent += `,${row.TotalOverall}\n`;
        });
    }
    
    csvContent += '\n';
    
    // Forecast Data Section
    csvContent += 'FUTURE PREDICTIONS (2027-2036)\n';
    csvContent += 'Year,Predicted Total,Most Enrolled Grade,Most Enrolled Count,Least Enrolled Grade,Least Enrolled Count\n';
    
    if (forecastAnalysisData) {
        forecastAnalysisData.forecast_analysis.forEach(row => {
            csvContent += `${row.year},${row.predicted_total},${row.most_enrolled.grade},${row.most_enrolled.predicted_count},${row.least_enrolled.grade},${row.least_enrolled.predicted_count}\n`;
        });
    }
    
    // Create download link
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement('a');
    link.setAttribute('href', encodedUri);
    link.setAttribute('download', `Enrollment_Data_${new Date().toISOString().split('T')[0]}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// ============================================
// Toast Notification
// ============================================
function showToast(message) {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}
