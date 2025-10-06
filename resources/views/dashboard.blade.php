@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
 <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet"/>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
:root {
    --primary-green: #3E7B27;
    --primary-green-hover: #2f5f1e;
    --primary-green-light: #f0f7ed;
}
* 
{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
}

.dashboard-header {
    margin-bottom: 32px;
}

.dashboard-header h2 {
    font-size: 28px;
    font-weight: 600;
    color: #222;
    margin: 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    margin-bottom: 32px;
}

.stat-card {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    border: 1px solid #e5e5e5;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.12);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-green) 0%, var(--primary-green-hover) 100%);
}

.stat-card h3 {
    font-size: 14px;
    font-weight: 600;
    color: #222;
    margin: 0 0 12px 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-card .stat-value {
    font-size: 36px;
    font-weight: 700;
    color: var(--primary-green);
    margin: 0;
    line-height: 1;
}

.stat-card .stat-icon {
    position: absolute;
    right: 24px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 30px;
    color: var(--primary-green-light);
    color: #3E7B27;
}

.chart-wrapper {
    background: white;
    border-radius: 10px;
    padding: 24px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
}

.chart-wrapper h3 {
    font-size: 20px;
    font-weight: 600;
    color: #222;
    margin: 0 0 24px 0;
}

.chart-container {
    position: relative;
    height: 400px;
}

.no-data {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 400px;
    color: #6c757d;
}

.no-data i {
    font-size: 64px;
    opacity: 0.3;
    margin-bottom: 16px;
    
}

.no-data p {
    font-size: 16px;
    margin: 0;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .chart-container {
        height: 300px;
    }
}
</style>

<div class="main">
    <div class="dashboard-header">
        <h2><i class="fas fa-chart-line me-2" style="color: var(--primary-green);"></i>Dashboard Overview</h2>
    </div>

    {{-- Statistics Cards --}}
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Users</h3>
            <p class="stat-value">{{ $totalUsers }}</p>
            <i class="fas fa-users stat-icon"></i>
        </div>

        <div class="stat-card">
            <h3>Total IP Records</h3>
            <p class="stat-value">{{ $totalIpRecords }}</p>
            <i class="fas fa-folder stat-icon"></i>
        </div>

        <div class="stat-card">
            <h3>Total COC Issued</h3>
            <p class="stat-value">{{ $totalCOC }}</p>
            <i class="fas fa-certificate stat-icon"></i>
        </div>

        <div class="stat-card">
            <h3>Total Pending</h3>
            <p class="stat-value">{{ $totalPending }}</p>
            <i class="fas fa-clock stat-icon"></i>
        </div>
    </div>

    {{-- Chart Section --}}
    <div class="chart-wrapper">
        <h3>IP Applicant Monthly Record</h3>
        <div class="chart-container" id="chartArea">
            <canvas id="barChart"></canvas>
        </div>
    </div>
</div>

<script>
const chartLabels = @json($chartLabels);
const chartData = @json($chartData);

if (chartLabels.length === 0 || chartData.length === 0) {
    document.getElementById('chartArea').innerHTML = `
        <div class="no-data">
            <i class="fas fa-chart-bar"></i>
            <p>No data available</p>
        </div>
    `;
} else {
    const ctx = document.getElementById('barChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Number of Applications',
                data: chartData,
                backgroundColor: 'rgba(62, 123, 39, 0.6)',
                borderColor: 'rgba(62, 123, 39, 1)',
                borderWidth: 2,
                borderRadius: 8,
                barThickness: 40
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        font: {
                            size: 14,
                            weight: '600'
                        },
                        color: '#222',
                        padding: 16
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        precision: 0,
                        font: {
                            size: 12
                        },
                        color: '#6c757d'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    ticks: {
                        font: {
                            size: 12
                        },
                        color: '#6c757d'
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}
</script>

@endsection
