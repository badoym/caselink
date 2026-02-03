<!DOCTYPE html>
<html lang="en">
    <head>
        @include('layouts.head')
    </head>
    <body>
        @if(session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'success',
                        title: 'Congratulations!',
                        text: '{{ session("success") }}',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#3085d6'
                    });
                });
            </script>
        @endif

        <nav class="navbar navbar-expand-lg bg-body-tertiary">
             @include('layouts.topnavbar')
        </nav>


        <div class="main">
            <div class="sidebar" id="sidebar">
                
                @include('layouts.sidenavbar')

            </div>

            <div class="content" id="content">
                <h2>List of Barangays</h2>
                <p class="mb-0 fw-lighter">List of barangays with corresponding case records</p>
                <br>
                <!-- Dashboard Cards -->
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="card p-3 rounded-2 filter-card" data-status="all">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-primary text-white me-3">
                                    <i class="bi-people"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_barangays}}</h5>
                                    <small class="text-muted">Total Barangay</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <!-- LEFT CARD: Barangay List -->
                    <div class="col-lg-8 mb-6">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                                    <div class="semester-switches d-flex gap-4 align-items-center" style="background-color:transparent"></div>
                                    <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                                        <button type="button" class="tab-btn active" data-bs-toggle="modal" data-bs-target="#addtModal">
                                            <i class="bi bi-plus-circle me-1"></i> Add New Barangay
                                        </button>
                                    </div>
                                </div>
                                <br>
                                <table id="dataTable" class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Barangay</th>
                                            <th scope="col">Contact No.</th>
                                            <th scope="col">Email Address</th>
                                            <th scope="col">No. of Cases</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($barangays as $index => $barangay)
                                            <tr class="officer-row" data-status="">
                                                <th scope="row">{{$index+1}}</th>
                                                <td>{{ucwords($barangay->barangay)}}</td>
                                                <td>{{$barangay->contactnumber}}</td>
                                                <td>{{$barangay->emailaddress}}</td>
                                                <td>
                                                    {{
                                                        $barangay->marijuanas_count +
                                                        $barangay->methamphetamines_count +
                                                        $barangay->gamblings_count +
                                                        $barangay->firearms_count +
                                                        $barangay->loggings_count +
                                                        $barangay->fishings_count +
                                                        $barangay->thefts_count +
                                                        $barangay->robberies_count +
                                                        $barangay->carnaps_count +
                                                        $barangay->motorcycles_count +
                                                        $barangay->rapes_count +
                                                        $barangay->murders_count +
                                                        $barangay->homicides_count +
                                                        $barangay->injuries_count +
                                                        $barangay->wanted_people_count +
                                                        $barangay->most_wanted_people_count
                                                    }}
                                                </td>
                                                <td>
                                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $barangay->id }}">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                </td>
                                            </tr>

                                            <!-- MAIN EDIT MODAL -->
                                            <div class="modal fade" id="editModal{{ $barangay->id }}" tabindex="-1" aria-labelledby="requestModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-xl">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="requestModalLabel">Barangay Information</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <form action="{{route('admin.barangay.update', ['barangay' => $barangay->id])}}" method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                @method('PUT')

                                                                <h5 class="mb-3">Barangay Basic Information</h5>

                                                                <div class="row g-2">
                                                                    <div class="col-md-12">
                                                                        <label class="form-label">Barangay</label>
                                                                        <input type="text" name="barangay" class="form-control" value="{{$barangay->barangay}}" required>
                                                                    </div>
                                                                </div>

                                                                <div class="row g-2 mt-3">
                                                                    <div class="col-md-6">
                                                                        <label class="form-label">Contact Number</label>
                                                                        <input type="number" name="contactnumber" class="form-control" value="{{$barangay->contactnumber}}" required>
                                                                    </div>

                                                                    <div class="col-md-6">
                                                                        <label class="form-label">Email Address</label>
                                                                        <input type="email" name="emailaddress" class="form-control" value="{{$barangay->emailaddress}}" required>
                                                                    </div>
                                                                </div>

                                                                <h5 class="mt-4 mb-3">Barangay Official Information</h5>

                                                                <div class="row g-2">
                                                                    <div class="col-md-6">
                                                                        <label class="form-label">Barangay Captain</label>
                                                                        <input type="text" name="barangaycaptain" class="form-control" value="{{$barangay->barangaycaptain}}" required>
                                                                    </div>

                                                                    <div class="col-md-6">
                                                                        <label class="form-label">Contact No.</label>
                                                                        <input type="text" name="contactnocaptain" class="form-control" value="{{$barangay->contactnocaptain}}" required>
                                                                    </div>
                                                                </div>

                                                                <button type="submit" class="btn btn-primary mt-4 float-end">
                                                                    Update Barangay Information
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </tbody>
                                    @endforeach
                                </table>
                            </div>
                            
                            <!-- MAIN ADD MODAL -->
                            <div class="modal fade" id="addtModal" tabindex="-1" aria-labelledby="requestModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="requestModalLabel">Barangay Information</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <form id="multiStepForm" action="{{route('admin.barangay.store')}}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                
                                                <!-- STEP 1 -->
                                                <div class="form-step active">
                                                    <h5 class="mb-3">Barangay Basic Information</h5>
                                                    <div class="row g-2">
                                                        <div class="col-md-12">
                                                            <label class="form-label">Barangay</label>
                                                            <input type="text" name="barangay" class="form-control" placeholder="e.g. Barangay Alangilanan" required>
                                                        </div>
                                                    </div>

                                                    <div class="row g-2 mt-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label">Contact Number</label>
                                                            <input type="number" name="contactnumber" class="form-control" placeholder="e.g. 09123456789" required>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label">Email Address</label>
                                                            <input type="email" name="emailaddress" class="form-control" placeholder="Enter email address" required>
                                                        </div>
                                                    </div>
                                                    <button type="button" class="btn btn-primary mt-3 next-step float-end">Next</button>
                                                </div>

                                                <!-- STEP 2 -->
                                                <div class="form-step">
                                                    <h5 class="mb-3">Barangay Official Information</h5>

                                                    <div class="row g-2">
                                                        <div class="col-md-6">
                                                            <label class="form-label">Barangay captain</label>
                                                            <input type="text" name="barangaycaptain" class="form-control" placeholder="Full Name" required>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label">Contact No.</label>
                                                            <input type="text" name="contactnocaptain" class="form-control" placeholder="0975xxxxxx" required>
                                                        </div>
                                                    </div>

                                                    <button type="button" class="btn btn-secondary mt-3 prev-step">Back</button>
                                                    <button type="submit" class="btn btn-primary mt-3 float-end">Submit Barangay Information</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                        <!-- RIGHT CARD: Pie Chart -->
                    <div class="col-lg-4 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="fw-semibold text-secondary mb-3">Cases Distribution</h5>

                                <canvas id="barangayPieChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
    <script src="script/toggle.js"></script><!-- SCRIPT LINK TO TOGGLE -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function () {
            $('#dataTable').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "pageLength": 10,
                "lengthMenu": [[10, 15, 20, 25, 50, 100], [10, 15, 20, 25, 50, 100]]
            });
        });
    </script>

    <script>
        //Para ni sa next2x na form sa bootstrap
        const steps = document.querySelectorAll(".form-step");
        const nextBtn = document.querySelectorAll(".next-step");
        const prevBtn = document.querySelectorAll(".prev-step");
        let currentStep = 0;

        nextBtn.forEach(btn => {
            btn.addEventListener("click", () => {
                steps[currentStep].classList.remove("active");
                currentStep++;
                steps[currentStep].classList.add("active");
            });
        });

        prevBtn.forEach(btn => {
            btn.addEventListener("click", () => {
                steps[currentStep].classList.remove("active");
                currentStep--;
                steps[currentStep].classList.add("active");
            });
        });
    </script>

    <script>
        //Para ni sa pag filter sa table gamit ang card
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.filter-card');
            const rows = document.querySelectorAll('.officer-row');

            cards.forEach(card => {
                card.addEventListener('click', function() {
                    const status = this.dataset.status;

                    rows.forEach(row => {
                        if (status === 'all' || row.dataset.status === status) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
    <script>
        const ctx = document.getElementById('barangayPieChart').getContext('2d');

        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    data: @json($chartData),
                    backgroundColor: [
                        '#0d6efd', '#198754', '#ffc107', '#dc3545',
                        '#6f42c1', '#20c997', '#fd7e14',
                        '#0dcaf0', '#adb5bd'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>

</html>