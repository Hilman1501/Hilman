@extends('layouts.app')

@section('content')
<div style="background: linear-gradient(90deg, #0066cc 0%, #003d99 100%); padding: 40px 40px 100px 40px; color: white; position: relative;">
    <h3 style="margin: 0 0 8px 0; font-weight: 500; font-size: 24px; letter-spacing: 0;">Dashboard</h3>
    <small style="opacity: 0.9; font-size: 14px; font-weight: 400;">Ticket Complaint Statistics & Overview</small>
</div>

<div style="background: #f5f7fa; padding: 0 40px 40px 40px; min-height: calc(100vh - 240px); margin-top: -70px; position: relative;">
    
    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #4a90e2;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="margin: 0; color: #6c757d; font-size: 13px; font-weight: 500;">Total Tickets</p>
                        <h2 style="margin: 5px 0 0 0; color: #2c3e50; font-weight: 700;">{{ $totalTickets }}</h2>
                    </div>
                    <div style="width: 50px; height: 50px; background: #e3f2fd; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa fa-ticket-alt" style="font-size: 24px; color: #4a90e2;"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #bdbdbd;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="margin: 0; color: #6c757d; font-size: 13px; font-weight: 500;">Open</p>
                        <h2 style="margin: 5px 0 0 0; color: #2c3e50; font-weight: 700;">{{ $openTickets }}</h2>
                    </div>
                    <div style="width: 50px; height: 50px; background: #f5f5f5; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa fa-inbox" style="font-size: 24px; color: #bdbdbd;"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #ffa726;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="margin: 0; color: #6c757d; font-size: 13px; font-weight: 500;">Assigned</p>
                        <h2 style="margin: 5px 0 0 0; color: #2c3e50; font-weight: 700;">{{ $assignedTickets }}</h2>
                    </div>
                    <div style="width: 50px; height: 50px; background: #fff3e0; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa fa-tasks" style="font-size: 24px; color: #ffa726;"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #66bb6a;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="margin: 0; color: #6c757d; font-size: 13px; font-weight: 500;">Closed</p>
                        <h2 style="margin: 5px 0 0 0; color: #2c3e50; font-weight: 700;">{{ $closedTickets }}</h2>
                    </div>
                    <div style="width: 50px; height: 50px; background: #e8f5e9; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa fa-check-circle" style="font-size: 24px; color: #66bb6a;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- NCR Statistics Pie Chart -->
    <div class="row g-3 mb-4">
        <div class="col-md-12">
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div>
                        <h6 style="margin: 0; color: #2c3e50; font-weight: 600;">NCR Status Distribution</h6>
                        <p style="margin: 5px 0 0 0; color: #6c757d; font-size: 12px;">Distribution of closed tickets by NCR status</p>
                    </div>
                    <div style="background: #e3f2fd; padding: 8px 16px; border-radius: 8px;">
                        <span style="color: #1565c0; font-weight: 600; font-size: 14px;">Total Closed: {{ $ncrData['total'] }}</span>
                    </div>
                </div>
                <div class="row align-items-center">
                    <!-- Pie Chart -->
                    <div class="col-md-6">
                        <div style="height: 300px; position: relative; display: flex; align-items: center; justify-content: center;">
                            <canvas id="ncrPieChart"></canvas>
                        </div>
                    </div>
                    <!-- Legend & Stats -->
                    <div class="col-md-6">
                        <div style="padding: 20px;">
                            <!-- Open NCR -->
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 15px; background: #fff3e0; border-radius: 8px; margin-bottom: 12px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 16px; height: 16px; background: #ffa726; border-radius: 4px;"></div>
                                    <span style="color: #2c3e50; font-weight: 600; font-size: 14px;">Open NCR</span>
                                </div>
                                <div style="text-align: right;">
                                    <div style="color: #2c3e50; font-weight: 700; font-size: 20px;">{{ $ncrData['open'] }}</div>
                                    <div style="color: #6c757d; font-size: 11px;">
                                        {{ $ncrData['total'] > 0 ? number_format(($ncrData['open'] / $ncrData['total']) * 100, 1) : 0 }}%
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Without NCR -->
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 15px; background: #ffebee; border-radius: 8px; margin-bottom: 12px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 16px; height: 16px; background: #e74c3c; border-radius: 4px;"></div>
                                    <span style="color: #2c3e50; font-weight: 600; font-size: 14px;">Without NCR</span>
                                </div>
                                <div style="text-align: right;">
                                    <div style="color: #2c3e50; font-weight: 700; font-size: 20px;">{{ $ncrData['without'] }}</div>
                                    <div style="color: #6c757d; font-size: 11px;">
                                        {{ $ncrData['total'] > 0 ? number_format(($ncrData['without'] / $ncrData['total']) * 100, 1) : 0 }}%
                                    </div>
                                </div>
                            </div>
                            
                            <!-- With NCR -->
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 15px; background: #e8f5e9; border-radius: 8px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 16px; height: 16px; background: #66bb6a; border-radius: 4px;"></div>
                                    <span style="color: #2c3e50; font-weight: 600; font-size: 14px;">With NCR</span>
                                </div>
                                <div style="text-align: right;">
                                    <div style="color: #2c3e50; font-weight: 700; font-size: 20px;">{{ $ncrData['with'] }}</div>
                                    <div style="color: #6c757d; font-size: 11px;">
                                        {{ $ncrData['total'] > 0 ? number_format(($ncrData['with'] / $ncrData['total']) * 100, 1) : 0 }}%
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart: Tickets by Priority -->
    <div class="row g-3 mb-4">
        <div class="col-md-12">
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h6 style="margin: 0 0 20px 0; color: #2c3e50; font-weight: 600;">Tickets by Priority</h6>
                <div style="height: 350px; position: relative;">
                    <canvas id="priorityChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart: Time to Finish -->
    <div class="row g-3 mb-4">
        <div class="col-md-12">
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h6 style="margin: 0 0 20px 0; color: #2c3e50; font-weight: 600;">Average Response Time by Priority (Hours)</h6>
                <div style="height: 350px; position: relative;">
                    <canvas id="timeToPushChart"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(function(){
    // ========== NCR PIE CHART ==========
    const ncrData = {!! json_encode($ncrData) !!};
    
    new Chart(document.getElementById('ncrPieChart'), {
        type: 'doughnut',
        data: {
            labels: ['Open NCR', 'Without NCR', 'With NCR'],
            datasets: [{
                data: [ncrData.open, ncrData.without, ncrData.with],
                backgroundColor: [
                    '#ffa726',  // Orange for Open
                    '#e74c3c',  // Red for Without NCR
                    '#66bb6a'   // Green for With NCR
                ],
                borderWidth: 3,
                borderColor: '#ffffff',
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const total = ncrData.total;
                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            return label + ': ' + value + ' (' + percentage + '%)';
                        }
                    },
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    }
                }
            },
            cutout: '60%'
        }
    });

    // ========== TICKETS BY PRIORITY CHART (Real Monthly Data) ==========
    const monthlyData = {!! json_encode($monthlyData) !!};

    const monthLabels = Object.values(monthlyData).map(d => d.label);
    const highData = Object.values(monthlyData).map(d => d.HIGH);
    const mediumData = Object.values(monthlyData).map(d => d.MEDIUM);
    const lowData = Object.values(monthlyData).map(d => d.LOW);

    new Chart(document.getElementById('priorityChart'), {
        type: 'bar',
        data: {
            labels: monthLabels,
            datasets: [
                {
                    label: 'HIGH',
                    data: highData,
                    backgroundColor: '#e74c3c',
                    borderRadius: 4,
                    barPercentage: 0.85,
                    categoryPercentage: 0.95,
                },
                {
                    label: 'MEDIUM',
                    data: mediumData,
                    backgroundColor: '#ffa726',
                    borderRadius: 4,
                    barPercentage: 0.85,
                    categoryPercentage: 0.95,
                },
                {
                    label: 'LOW',
                    data: lowData,
                    backgroundColor: '#2ECC71',
                    borderRadius: 4,
                    barPercentage: 0.85,
                    categoryPercentage: 0.95,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { 
                    display: true,
                    position: 'top',
                    labels: {
                        font: { size: 12, weight: 'bold' },
                        padding: 15,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.y + ' tickets';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Tickets',
                        font: { size: 13, weight: 'bold' }
                    },
                    ticks: {
                        stepSize: 1,
                        font: { size: 12 }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Month',
                        font: { size: 13, weight: 'bold' }
                    },
                    ticks: {
                        font: { size: 12, weight: 'bold' }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // ========== TIME TO FINISH CHART (Average Response Time by Priority per Month) ==========
    const monthlyTimeData = {!! json_encode($monthlyTimeData) !!};

    const timeMonthLabels = Object.values(monthlyTimeData).map(d => d.label);
    const timeHighData = Object.values(monthlyTimeData).map(d => d.HIGH);
    const timeMediumData = Object.values(monthlyTimeData).map(d => d.MEDIUM);
    const timeLowData = Object.values(monthlyTimeData).map(d => d.LOW);

    new Chart(document.getElementById('timeToPushChart'), {
        type: 'bar',
        data: {
            labels: timeMonthLabels,
            datasets: [
                {
                    label: 'HIGH',
                    data: timeHighData,
                    backgroundColor: '#e74c3c',
                    borderRadius: 4,
                    barPercentage: 0.85,
                    categoryPercentage: 0.95,
                },
                {
                    label: 'MEDIUM',
                    data: timeMediumData,
                    backgroundColor: '#ffa726',
                    borderRadius: 4,
                    barPercentage: 0.85,
                    categoryPercentage: 0.95,
                },
                {
                    label: 'LOW',
                    data: timeLowData,
                    backgroundColor: '#2ECC71',
                    borderRadius: 4,
                    barPercentage: 0.85,
                    categoryPercentage: 0.95,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { 
                    display: true,
                    position: 'top',
                    labels: {
                        font: { size: 12, weight: 'bold' },
                        padding: 15,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const hours = context.parsed.y;
                            if (hours === 0) return context.dataset.label + ': No data';
                            
                            // Convert hours to readable format
                            const totalMinutes = hours * 60;
                            const days = Math.floor(totalMinutes / 1440);
                            const hrs = Math.floor((totalMinutes % 1440) / 60);
                            const mins = Math.floor(totalMinutes % 60);
                            
                            let formatted = '';
                            if (days > 0) formatted += days + 'd ';
                            if (hrs > 0) formatted += hrs + 'h ';
                            if (mins > 0) formatted += mins + 'm';
                            
                            return context.dataset.label + ': ' + (formatted || '0m');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Average Response Time (Hours)',
                        font: { size: 13, weight: 'bold' }
                    },
                    ticks: {
                        font: { size: 12 }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Month',
                        font: { size: 13, weight: 'bold' }
                    },
                    ticks: {
                        font: { size: 12, weight: 'bold' }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
});
</script>
@endpush