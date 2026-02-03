<!DOCTYPE html>
<html lang="en">
    <head>
        @include('layouts.head')
    </head>
    <body>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
             @include('layouts.topnavbar')
        </nav>


        <div class="main">
            <div class="sidebar" id="sidebar">
                
                @include('layouts.sidenavbar')

            </div>

            <div class="content" id="content">
                <h2>Dashboard</h2>
                <p class="mb-0 fw-lighter">Community Crime Overview</p>
                <br>
                <!-- Dashboard Cards -->
                <div class="row g-3">
                    <div class="col-md">
                        <div class="card p-3 rounded-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-primary text-white me-3">
                                    <i class="bi bi-shield-exclamation"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_crime}}</h5>
                                    <small class="text-muted">Total Crime</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md">
                        <div class="card p-3 rounded-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-primary text-white me-3">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_barangay}}</h5>
                                    <small class="text-muted">Total Barangay</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md">
                        <div class="card p-3 rounded-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-primary text-white me-3">
                                    <i class="bi bi-person-badge"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_officer}}</h5>
                                    <small class="text-muted">Total Police Officer</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md">
                        <div class="card p-3 rounded-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-primary text-white me-3">
                                    <i class="bi bi-pencil-square"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$todaytransaction}}</h5>
                                    <small class="text-muted">Today's Transactions</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <br>
                <div class="row g-3">
                    <div class="col-md">
                        <div class="card p-2 rounded-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-light text-primary  me-3">
                                    <i class="bi bi-shield-exclamation"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_illegal_drugs}}</h5>
                                    <small class="text-muted">Illegal Drugs</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md">
                        <div class="card p-2 rounded-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-light text-primary me-3">
                                    <i class="bi bi-exclamation-triangle"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_illegal_activities}}</h5>
                                    <small class="text-muted">Illegal Activities</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md">
                        <div class="card p-2 rounded-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-light text-primary me-3">
                                    <i class="bi bi-house-fill"></i> <!-- changed icon -->
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_property_crimes}}</h5>
                                    <small class="text-muted">Property Crimes</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md">
                        <div class="card p-2 rounded-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-light text-primary me-3">
                                    <i class="bi bi-car-front-fill"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_vehicle_crimes}}</h5>
                                    <small class="text-muted">Vehicle Crimes</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md">
                        <div class="card p-2 rounded-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-light text-primary me-3">
                                    <i class="bi bi-person-lines-fill"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_crime_againts_person}}</h5>
                                    <small class="text-muted">Crimes Person</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md">
                        <div class="card p-2 rounded-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-light text-primary me-3">
                                    <i class="bi bi-file-earmark-text-fill"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_warrants}}</h5>
                                    <small class="text-muted">Warrants</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                            
                            <!-- YEAR DROPDOWN -->
                            <form method="GET" class="mb-0">
                                <div class="input-group">
                                    <span class="input-group-text">📅 Year</span>
                                    <select name="year" class="form-select" onchange="this.form.submit()">
                                        @for($y = now()->year; $y >= 2020; $y--)
                                            <option value="{{ $y }}" {{ $y == $selectedYear ? 'selected' : '' }}>
                                                {{ $y }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </form>

                            <!-- EXPORT PDF BUTTON -->
                            <button class="btn btn-danger d-flex align-items-center gap-1" onclick="exportPDF()">
                                📄 Export PDF
                            </button>

                        </div>
                    </div>

                    <!-- CHART BODY -->
                    <div class="card-body">
                        <div class="card-header bg-white">
                            <h4>Graphical Report of Cases</h4>
                        </div>
                        <div style="position: relative; height: 600px;">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>    
                </div>
                <br>
                <div class="card-body">

                    <div class="card-header bg-white mb-3">
                        <h4>Graphical Report of Cases</h4>
                    </div>

                    <div class="row">

                        <!-- PIE CHART -->
                        <div class="col-md-6 mb-3">
                            <div class="card shadow-sm h-100">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="mb-3">Case Status Distribution</h5>

                                    <div class="chart-wrapper">
                                        <canvas id="barangayPieChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- OTHER CHART / PLACEHOLDER -->
                        <div class="col-md-6 mb-3">
                            <div class="card shadow-sm h-100">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="mb-3">Case Status Distribution</h5>

                                    <div class="chart-wrapper">
                                        <canvas id="caseStatusPieChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </body>
    <script src="script/toggle.js"></script><!-- SCRIPT LINK TO TOGGLE -->

    <!-- Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');

        const currentYear = {{ $currentYear }};
        const previousYear = {{ $previousYear }};
        const currentYearData = @json($currentYearData);
        const previousYearData = @json($previousYearData);

        // Dynamic colors per category
        const categoryColors = [
            '#2ecc71','#27ae60','#f1c40f','#e67e22','#d35400',
            '#16a085','#3498db','#2980b9','#9b59b6','#8e44ad',
            '#7f8c8d','#e84393','#c0392b','#96281b','#e17055',
            '#f39c12','#d35400'
        ];

        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [
                    ['Methamphetamine'],['Marijuana'],['Gambling'],['Loose','Firearms'],
                    ['Illegal','Logging'],['Illegal','Fishing'],['Theft'],['Robbery'],
                    ['Carnapping'],
                    ['Rape'],['Murder'],['Homicide'],['Physical','Injury'],
                    ['Wanted','Person'],['Most Wanted','Person']
                ],
                datasets: [
                    {
                        label: previousYear + ' (Previous)',
                        data: previousYearData,
                        backgroundColor: '#dcdde1',
                        borderRadius: 6,
                        barThickness: 10
                    },
                    {
                        label: currentYear + ' (Current)',
                        data: currentYearData,
                        backgroundColor: categoryColors,
                        borderRadius: 6,
                        barThickness: 10
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            maxRotation: 0,
                            minRotation: 0,
                            autoSkip: false,
                            font: context => ({
                                size: window.innerWidth < 768 ? 9 : 11
                            })
                        }
                    }
                }
            }
        });

        // Export to PDF
        function exportPDF() {
            html2canvas(document.getElementById('salesChart')).then(canvas => {
                const img = canvas.toDataURL('image/png');
                const pdf = new jspdf.jsPDF('landscape');
                pdf.addImage(img, 'PNG', 10, 10, 280, 150);
                pdf.save('Crime_Report_' + currentYear + '.pdf');
            });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('barangayPieChart');

            if (!ctx) {
                console.log('Canvas not found');
                return;
            }

            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        data: @json($chartData),
                        backgroundColor: [
                            '#0d6efd', '#198754', '#ffc107', '#dc3545',
                            '#6f42c1', '#20c997', '#fd7e14',
                            '#0dcaf0', '#adb5bd', '#6610f2',
                            '#e83e8c', '#6c757d'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'left',   // 👈 DIRI ANG KEY
                            align: 'center',
                            labels: {
                                boxWidth: 14,
                                padding: 15
                            }
                        }
                    }
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const ctxStatus = document.getElementById('caseStatusPieChart');
            if (!ctxStatus) return;

            new Chart(ctxStatus, {
                type: 'pie',
                data: {
                    labels: [
                        'Under Investigation',
                        'Filed in Court',
                        'Closed'
                    ],
                    datasets: [{
                        data: [
                            @json($underInvestigation),
                            @json($filedInCourt),
                            @json($closedCases)
                        ],
                        backgroundColor: [
                            '#ffc107', // Under Investigation
                            '#0d6efd', // Filed in Court
                            '#198754'  // Closed
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'left'
                        }
                    }
                }
            });

        });
    </script>

</html>