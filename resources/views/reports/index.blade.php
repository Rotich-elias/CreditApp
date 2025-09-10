@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <header class="header no-print">
        <h1>Reports</h1>
        <button onclick="window.print()" class="btn-primary">Print Report</button>
    </header>

    <div class="report-container">
        <section id="printable-area">
            <div class="print-header">
                <h2>MotoParts - Summary Report</h2>
                <p>Generated on: {{ now()->format('d M Y, H:i') }}</p>
            </div>

            <hr class="report-divider">

            <div class="report-section">
                <h3>Customer Registrations Over Time</h3>
                <p>This chart shows the number of new customer registrations per month for the last year.</p>
                <div class="chart-container">
                    <canvas id="registrationsChart"></canvas>
                </div>
            </div>

            <hr class="report-divider">

            <div class="report-section">
                <h3>Top 5 Most Stocked Parts</h3>
                <p>This chart shows the parts with the highest stock quantity.</p>
                <div class="chart-container">
                    <canvas id="partsChart"></canvas>
                </div>
            </div>

            <hr class="report-divider">

            <div class="report-section">
                <h3>Top 5 Customers by Credit Balance</h3>
                <p>This chart shows the customers with the highest outstanding credit balance.</p>
                <div class="chart-container">
                    <canvas id="creditChart"></canvas>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const registrationsCtx = document.getElementById('registrationsChart');

        new Chart(registrationsCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($registrationsChartLabels) !!},
                datasets: [{
                    label: '# of Registrations',
                    data: {!! json_encode($registrationsChartData) !!},
                    backgroundColor: 'rgba(255, 102, 0, 0.6)',
                    borderColor: 'rgba(255, 102, 0, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                },
                responsive: true,
                maintainAspectRatio: false
            }
        });

        const partsCtx = document.getElementById('partsChart');
        new Chart(partsCtx, {
            type: 'pie',
            data: {
                labels: {!! json_encode($partsChartLabels) !!},
                datasets: [{
                    label: 'Stock Quantity',
                    data: {!! json_encode($partsChartData) !!},
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(75, 192, 192, 0.6)',
                        'rgba(153, 102, 255, 0.6)',
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });

        const creditCtx = document.getElementById('creditChart');
        new Chart(creditCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($creditChartLabels) !!},
                datasets: [{
                    label: 'Credit Balance ($)',
                    data: {!! json_encode($creditChartData) !!},
                    backgroundColor: 'rgba(75, 192, 192, 0.6)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y', // This makes it a horizontal bar chart
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value, index, values) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                },
                responsive: true,
                maintainAspectRatio: false
            }
        });
    });
</script>
@endpush

@push('styles')
<style>
    .report-container { background: var(--white-color); padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .btn-primary { background-color: var(--primary-color); color: var(--white-color); padding: 0.6rem 1.2rem; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background-color 0.3s; border: none; cursor: pointer; }
    .btn-primary:hover { background-color: #e65c00; }
    .report-section { margin-bottom: 3rem; }
    .chart-container { position: relative; height: 400px; margin-top: 1.5rem; }
    .report-divider { border: 0; border-top: 1px solid #eee; margin: 2rem 0; }
    .print-header { display: none; }

    @media print {
        .no-print, .sidebar, .user-info, .logout-form { display: none !important; }
        body { display: block; }
        .main-content { margin-left: 0; width: 100%; padding: 0; }
        .report-container, .header { box-shadow: none; border: none; }
        .print-header { display: block; text-align: center; }
        .header h1 { display: none; }
    }
</style>
@endpush