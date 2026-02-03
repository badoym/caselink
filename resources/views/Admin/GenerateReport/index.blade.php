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
                <div id="pageTitle">
                    <h2>Generate Reports</h2>
                    <p class="mb-0 fw-lighter">Community Crime Overview</p>
                </div>
                <br>
                <!-- Dashboard Cards -->
                <div class="row g-3" id="filterSection">
                    <div class="col-md">
                        <div class="card p-3 rounded-2">
                            <div class="row g-3 align-items-center">

                                <div class="col-md-3">
                                    <div class="input-group">
                                        <span class="input-group-text">📅 From</span>
                                        <input type="date" id="from_date" class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="input-group">
                                        <span class="input-group-text">📅 To</span>
                                        <input type="date" id="to_date" class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="input-group">
                                        <span class="input-group-text">📂 Case</span>
                                        <select id="case_type" class="form-select">
                                            <option value="all">All Cases</option>
                                            <option value="Methamphetamine">Methamphetamine</option>
                                            <option value="Marijuana">Marijuana</option>
                                            <option value="Gambling">Gambling</option>
                                            <option value="Firearm">Firearm</option>
                                            <option value="Logging">Logging</option>
                                            <option value="Fishing">Fishing</option>
                                            <option value="Theft">Theft</option>
                                            <option value="Robbery">Robbery</option>
                                            <option value="Carnap">Carnap</option>
                                            <option value="Rape">Rape</option>
                                            <option value="Murder">Murder</option>
                                            <option value="Homicide">Homicide</option>
                                            <option value="Injury">Injury</option>
                                            <option value="WantedPerson">Wanted Person</option>
                                            <option value="MostWantedPerson">Most Wanted Person</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <button class="btn btn-danger w-100" onclick="exportPDF()">
                                        📄 Export PDF
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <br>
                <div id="reportHeader" style="display:none; text-align:center; margin-bottom:20px;">
                    <h3 class="fw-bold mb-1">Community Crime Report</h3>
                    <p id="reportDateRange" class="text-muted mb-0"></p>
                </div>
                <div class="row g-3">
                    <div class="col-md">
                        <div class="card p-2 rounded-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-light text-primary  me-3">
                                    <i class="bi bi-shield-exclamation"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold" id="illegal_drugs">0</h5>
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
                                    <h5 class="mb-0 fw-bold" id="illegal_activities">0</h5>
                                    <small class="text-muted">Illegal Activities</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md">
                        <div class="card p-2 rounded-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-light text-primary me-3">
                                    <i class="bi bi-house-fill"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold" id="property_crimes">0</h5>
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
                                    <h5 class="mb-0 fw-bold" id="vehicle_crimes">0</h5>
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
                                    <h5 class="mb-0 fw-bold" id="crimes_against_person">0</h5>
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
                                    <h5 class="mb-0 fw-bold" id="warrants">0</h5>
                                    <small class="text-muted">Warrants</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="card shadow-sm">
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
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="card-header bg-white">
                            <h4 class="mb-0">List of Suspects</h4>
                        </div>
                        <table class="table table-hover" id="dataTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Full Name</th>
                                    <th>Age</th>
                                    <th>Gender</th>
                                    <th>Resident</th>
                                    <th>Case Type</th>
                                    <th>Status</th>
                                    <th>Date Reported</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </body>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const labels = [
            ['Meth','amphetamine'], // will break into two lines
            'Marijuana',
            'Gambling',
            'Firearm',
            'Logging',
            'Fishing',
            'Theft',
            'Robbery',
            'Carnap',
            'Rape',
            'Murder',
            'Homicide',
            'Injury',
            ['Wanted','Person'], // will break into two lines
            ['Most','Wanted','Person'] // three lines
        ];

        const ctx = document.getElementById('salesChart').getContext('2d');

        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Cases',
                    data: [], 
                    backgroundColor: '#3498db',
                    borderRadius: 6,
                    barThickness: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                    x: {
                        grid: { display: false },
                        ticks: {
                            maxRotation: 0,
                            minRotation: 0,
                            autoSkip: false,
                            font: context => ({ size: window.innerWidth < 768 ? 9 : 11 })
                        }
                    }
                },
                plugins: { legend: { display: false } }
            }
        });

        function loadReport() {
            fetch(`{{ route('admin.admin.report.ajax') }}?from_date=${from_date.value}&to_date=${to_date.value}&case_type=${case_type.value}`)
                .then(res => res.json())
                .then(data => {
                    chart.data.datasets[0].data = data.chartData;
                    chart.update();
                    if (document.getElementById('illegal_drugs')) 
                        document.getElementById('illegal_drugs').innerText = data.totals.illegal_drugs;
                    if (document.getElementById('illegal_activities')) 
                        document.getElementById('illegal_activities').innerText = data.totals.illegal_activities;
                    if (document.getElementById('property_crimes')) 
                        document.getElementById('property_crimes').innerText = data.totals.property_crimes;
                    if (document.getElementById('vehicle_crimes')) 
                        document.getElementById('vehicle_crimes').innerText = data.totals.vehicle_crimes;
                    if (document.getElementById('crimes_against_person')) 
                        document.getElementById('crimes_against_person').innerText = data.totals.crimes_against_person;
                    if (document.getElementById('warrants')) 
                        document.getElementById('warrants').innerText = data.totals.warrants;

                    // Update table
                    let tbody = document.querySelector('#dataTable tbody');
                    tbody.innerHTML = '';
                    data.tableData.forEach((row, i) => {
                        tbody.innerHTML += `
                            <tr>
                                <td>${i + 1}</td>
                                <td>
                                    ${
                                        [
                                            'Illegal Logging',
                                            'Illegal Fishing',
                                            'Theft',
                                            'Robbery',
                                            'Carnapping',
                                            'Rape',
                                            'Homicides',
                                            'Murder',
                                            'Physical Injury',
                                        ].includes(row.casetype)
                                            ? `${row.suspectfirstname ?? '-'} ${row.suspectmiddlename ?? '-'}. ${row.suspectlastname ?? '-'}`
                                            : `${row.firstname ?? '-'} ${row.middlename ?? '-'}. ${row.lastname ?? '-'}`
                                    }
                                </td>
                                <td>${row.age ?? '-'}</td>
                                <td>${row.gender ?? '-'}</td>
                                <td>
                                    ${
                                        ![
                                            'Illegal Logging',
                                            'Illegal Fishing',
                                            'Theft',
                                            'Robbery',
                                            'Carnapping',
                                            'Rape',
                                            'Homicides',
                                            'Murder',
                                            'Physical Injury',
                                        ].includes(data.casetype)
                                        && row.firstname
                                            ? `${row.province ?? '-'}, ${row.municipalitycity ?? '-'}, ${row.barangay ?? '-'}`
                                            : `${row.suspectprovince ?? '-'}, ${row.suspectmunicipalitycity ?? '-'}, ${row.suspectbarangay ?? '-'}`
                                    }
                                </td>
                                <td>${row.casetype ?? '-'}</td>
                                <td>${row.casestatus ?? '-'}</td>
                                <td>
                                    ${row.dateofapprehension 
                                        ? new Date(row.dateofapprehension).toLocaleDateString('en-US', {
                                            year: 'numeric',
                                            month: 'long',
                                            day: 'numeric'
                                        })
                                        : '-'}
                                </td>
                            </tr>
                        `;
                    });
                });
        }

        from_date.addEventListener('change', loadReport);
        to_date.addEventListener('change', loadReport);
        case_type.addEventListener('change', loadReport);
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        function exportPDF() {
            const { jsPDF } = window.jspdf;

            const content = document.getElementById('content');
            const filterSection = document.getElementById('filterSection');
            const reportHeader = document.getElementById('reportHeader');
            const reportDateRange = document.getElementById('reportDateRange');

            const from = from_date.value;
            const to = to_date.value;

            if (!from || !to) {
                alert('Please select From and To date first.');
                return;
            }

            // Format dates
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            const fromFormatted = new Date(from).toLocaleDateString('en-US', options);
            const toFormatted = new Date(to).toLocaleDateString('en-US', options);

            reportDateRange.innerText = `Report Period: ${fromFormatted} – ${toFormatted}`;

            // Hide filters, show header
            filterSection.style.display = 'none';
            reportHeader.style.display = 'block';

            html2canvas(content, {
                scale: 2,
                useCORS: true
            }).then(canvas => {

                const imgData = canvas.toDataURL('image/png');
                const pdf = new jsPDF('p', 'mm', 'a4');

                const pageWidth = pdf.internal.pageSize.getWidth();
                const pageHeight = pdf.internal.pageSize.getHeight();

                const imgWidth = pageWidth;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;

                let heightLeft = imgHeight;
                let position = 0;

                pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                heightLeft -= pageHeight;

                while (heightLeft > 0) {
                    position = heightLeft - imgHeight;
                    pdf.addPage();
                    pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                    heightLeft -= pageHeight;
                }

                pdf.save(`Crime_Report_${from}_${to}.pdf`);

                // Restore UI
                filterSection.style.display = '';
                pageTitle.style.display = 'none';
                reportHeader.style.display = 'none';
            });
        }
    </script>
</html>