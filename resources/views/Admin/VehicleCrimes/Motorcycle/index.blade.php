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
                <h2>List of All Carnapping Cases</h2>
                <p class="mb-0 fw-lighter">Overview of Police Force Activity</p>
                <br>
                <!-- Dashboard Cards -->
                <div class="row g-3">
                    <!-- Illegal Activities -->
                    <div class="col-md">
                        <div class="card p-3 rounded-2 filter-card">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-danger text-white me-3">
                                    <i class="bi-exclamation-octagon-fill"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_vehicle_crimes}}</h5>
                                    <small class="text-muted">No. of Vehicle Crimes</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gambling -->
                    <div class="col-md">
                        <div class="card p-3 rounded-2 filter-card">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-primary text-white me-3">
                                    <i class="bi-dice-5-fill"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_carnaping}}</h5>
                                    <small class="text-muted">No. of Carnapping Cases</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Loose Firearms -->
                    <div class="col-md">
                        <div class="card p-3 rounded-2 filter-card">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-primary text-white me-3">
                                    <i class="bi-bullseye"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_motorcycle}}</h5>
                                    <small class="text-muted">No. of Motorcycle Cases</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap" >
                            <div class="subject-tabs d-flex gap-2 p-1 rounded-5"
                                style="background-color: #f1f1f1;">
                                <a href="{{route('admin.vehiclecrimes.carnapping.index')}}" class="tab-btn " data-status="all">Carnapping</a>
                                <a href="{{route('admin.vehiclecrimes.motorcycle.index')}}" class="tab-btn active" data-status="processing">Motorcycle</a>
                            </div>

                            <button type="button" class="tab-btn active"  data-bs-toggle="modal" data-bs-target="#addtModal">
                                <i class="bi bi-plus-circle me-1"></i> Add Motorcycle Complainant
                            </button>
                        </div>
                        <br>
                        <table id="dataTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Full Name</th>
                                    <th scope="col">Age</th>
                                    <th scope="col">Gender</th>
                                    <th scope="col">Criminal Case</th>
                                    <th scope="col">Criminal Case Type</th>
                                    <th scope="col">Case Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($motorcycles as $index => $motorcycle)
                                    <tr class="officer-row" data-status="">
                                        <th scope="row">{{$index+1}}</th>
                                        <td>{{ucfirst($motorcycle->firstname)}} {{ucfirst($motorcycle->middlename)}}. {{ucfirst($motorcycle->lastname)}}</td>
                                        <td>{{$motorcycle->age}} Years Old</td>
                                        <td>{{ucfirst($motorcycle->gender)}}</td>
                                        <td>{{ucfirst($motorcycle->crimecategory)}}</td>
                                        <td>{{ucfirst($motorcycle->casetype)}}</td>
                                        <td>{{ucfirst($motorcycle->casestatus)}}</td>
                                        <td>
                                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#viewModa{{$motorcycle->id}}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{$motorcycle->id}}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- MAIN VIEW MODAL -->
                                    <div class="modal fade" id="viewModa{{$motorcycle->id}}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-xl">
                                            <div class="modal-content border-0">

                                                <!-- HEADER -->
                                                <div class="modal-header bg-dark text-white py-3">
                                                    <h5 class="modal-title fw-bold text-uppercase">
                                                        Philippine National Police  
                                                        <br>
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>

                                                <!-- BODY -->


                                                    <!-- FORM BORDER -->
                                                    <div style="padding: 25px;">

                                                        <div class="text-center mb-4">
                                                            <img src="{{ asset('images/PNP.png') }}" width="90" class="mb-2">
                                                            <h4 class="fw-bold text-uppercase">Republic of the Philippines</h4>
                                                            <h5 class="fw-semibold">Philippine National Police</h5>
                                                            <div class="fw-bold fs-5 mt-2">CUSTODIAL ARREST INFORMATION SHEET</div>
                                                        </div>

                                                        <!-- FORM BORDER -->
                                                        <div style="border: 2px solid black; padding: 30px;">

                                                            <!-- SECTION A -->
                                                            <div class="section-title">I. CASE INFORMATION</div>

                                                            <div class="line-row">
                                                                <div class="line-label">Case Category:</div>
                                                                <div class="line-value">{{$motorcycle->crimecategory}}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Case Status:</div>
                                                                <div class="line-value">{{$motorcycle->casestatus}}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Offense Committed:</div>
                                                                <div class="line-value">{{$motorcycle->casetype}}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Blotter Number:</div>
                                                                <div class="line-value">{{ $motorcycle->blotterno ?? 'N/A' }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Place of Incident:</div>
                                                                <div class="line-value">{{ $motorcycle->placeofincident_name }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Date of Apprehension:</div>
                                                                <div class="line-value">
                                                                    {{ \Carbon\Carbon::parse($motorcycle->dateofapprehension)->format('F d, Y') }}
                                                                </div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Time of Arrest:</div>
                                                                <div class="line-value">{{ $motorcycle->timeofarrest ?? 'N/A' }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Manner of Arrest:</div>
                                                                <div class="line-value">{{ $motorcycle->mannerofarrest ?? 'N/A' }}</div>
                                                            </div>

                                                            <br>
                                                            <!-- SECTION B -->
                                                            <div class="section-title mt-4">II. Complainant Personal Detail</div>

                                                            <div class="line-row">
                                                                <div class="line-label">Full Name:</div>
                                                                <div class="line-value">
                                                                    {{ $motorcycle->firstname }} {{ $motorcycle->middlename }} {{ $motorcycle->lastname }}
                                                                </div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Gender:</div>
                                                                <div class="line-value">{{ $motorcycle->gender }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Age:</div>
                                                                <div class="line-value">  {{ $motorcycle->age }} YEARS OLD</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Address:</div>
                                                                <div class="line-value">
                                                                    {{ $motorcycle->province }}, {{ $motorcycle->municipalitycity }}, {{ $motorcycle->barangay }}
                                                                </div>
                                                            </div>

                                                            <!-- SECTION B -->
                                                            <div class="section-title mt-4">II. SUSPECT PERSON</div>

                                                            <div class="line-row">
                                                                <div class="line-label">Full Name:</div>
                                                                <div class="line-value">
                                                                    {{ $motorcycle->suspectfirstname }} {{ $motorcycle->suspectmiddlename }} {{ $motorcycle->suspectlastname }}
                                                                </div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Gender:</div>
                                                                <div class="line-value">{{ $motorcycle->suspectgender }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Age:</div>
                                                                <div class="line-value">{{$motorcycle->suspectage}} YEARS OLD</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Address:</div>
                                                                <div class="line-value">
                                                                    {{ $motorcycle->suspectprovince }}, {{ $motorcycle->suspectmunicipalitycity }}, {{ $motorcycle->suspectbarangay }}
                                                                </div>
                                                            </div>

                                                            <br>
                                                            <!-- SECTION C -->
                                                            <div class="section-title mt-4">III. DETAILS OF ARREST</div>

                                                            <div class="line-row">
                                                                <div class="line-label">Car Brand - Model:</div>
                                                                <div class="line-value">{{$motorcycle->brandmodel}}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Color:</div>
                                                                <div class="line-value">{{$motorcycle->color}}</div>
                                                            </div>
                                                            <div class="line-row">
                                                                <div class="line-label">Plate No.:</div>
                                                                <div class="line-value">{{$motorcycle->plateno}}</div>
                                                            </div>
                                                            <div class="line-row">
                                                                <div class="line-label">Item Recovered:</div>
                                                                <div class="line-value">{{$motorcycle->itemrecovered}}</div>
                                                            </div>
                                                            <div class="line-row">
                                                                <div class="line-label">Facts:</div>
                                                                <div class="line-value">{{$motorcycle->facts}}</div>
                                                            </div>
                                                            <div class="line-row">
                                                                <div class="line-label">Case Status</div>
                                                                <div class="line-value">{{$motorcycle->casestatus}}</div>
                                                            </div>

                                                            <br>
                                                            <!-- SECTION D -->
                                                            <div class="section-title mt-4">V. INVESTIGATING OFFICER</div>

                                                            <div class="line-row">
                                                                <div class="line-label">Police Investigator:</div>
                                                                <div class="line-value">{{ $motorcycle->officer_firstname }} {{ $motorcycle->officer_middlename }}. {{ $motorcycle->officer_lastname }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Rank:</div>
                                                                <div class="line-value">{{ $motorcycle->officer_rank }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Station:</div>
                                                                <div class="line-value">{{ $motorcycle->station ?? 'MUNICIPALITY OF MANJUYOD' }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Remarks:</div>
                                                                <div class="line-value">{{ $motorcycle->remarks ?? 'N/A' }}</div>
                                                            </div>

                                                            <br>
                                                            <!-- SIGNATURES -->
                                                            <div class="section-title mt-4">V. SIGNATURE BLOCKS</div>

                                                            <div class="row text-center mt-5">
                                                                <div class="col-md-6">
                                                                    <div class="border-top pt-2 fw-bold">
                                                                        Signature of Arrested Person
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <div class="border-top pt-2 fw-bold">
                                                                        Signature of Arresting Officer
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>

                                                    </div> <!-- END BORDER -->

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- MAIN EDIT MODAL -->
                                    <div class="modal fade" id="editModal{{$motorcycle->id}}" tabindex="-1" aria-labelledby="requestModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-xl">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="requestModalLabel">Drug Case Information</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <form action="{{route('admin.vehiclecrimes.motorcycle.update', ['motorcycle' => $motorcycle->id])}}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')

                                                        <h5 class="mb-3">Reporting Person Information</h5>
                                                        <div class="row g-2 mb-3">
                                                            <div class="col-md-5">
                                                                <label class="form-label">First Name</label>
                                                                <input type="text" name="firstname" class="form-control" value="{{$motorcycle->firstname}}" required>
                                                            </div>
                                                            <div class="col-md-5">
                                                                <label class="form-label">Last Name</label>
                                                                <input type="text" name="lastname" class="form-control" value="{{$motorcycle->lastname}}" required>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <label class="form-label">M.I</label>
                                                                <input type="text" name="middlename" class="form-control" value="{{$motorcycle->middlename}}" required>
                                                            </div>
                                                        </div>

                                                        <div class="row g-2 mb-3">
                                                            <div class="col-md-5">
                                                                <label class="form-label">Gender</label>
                                                                <select class="form-select" name="gender" required>
                                                                    <option value="" disabled>Select Gender</option>
                                                                    <option value="Male" {{ $motorcycle->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                                                    <option value="Female" {{ $motorcycle->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                                                    <option value="Others" {{ $motorcycle->gender == 'Others' ? 'selected' : '' }}>Others</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-5">
                                                                <label class="form-label">Marital Status</label>
                                                                <select class="form-select" name="maritalstatus" required>
                                                                    <option value="" disabled>Select Marital Status</option>
                                                                    <option value="Single" {{ $motorcycle->maritalstatus == 'Single' ? 'selected' : '' }}>Single</option>
                                                                    <option value="Married" {{ $motorcycle->maritalstatus == 'Married' ? 'selected' : '' }}>Married</option>
                                                                    <option value="Divorced" {{ $motorcycle->maritalstatus == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                                                                    <option value="Widowed" {{ $motorcycle->maritalstatus == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                                                                    <option value="Separated" {{ $motorcycle->maritalstatus == 'Separated' ? 'selected' : '' }}>Separated</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <label class="form-label">Age</label>
                                                                <input type="text" name="age" class="form-control" value="{{$motorcycle->age}}" required>
                                                            </div>
                                                        </div>
                                                        
                                                        <h6 class="mb-2">Permanent Address</h6>
                                                        <div class="row g-2 mb-3">
                                                            <div class="col-md-4">
                                                                <label class="form-label">Province</label>
                                                                <select class="form-select" name="province" required>
                                                                    <option value="" disabled>Select Province</option>
                                                                    <option value="Negros Oriental" {{ $motorcycle->province == 'Negros Oriental' ? 'selected' : '' }}>Negros Oriental</option>
                                                                    <option value="Others" {{ $motorcycle->province == 'Others' ? 'selected' : '' }}>Others</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Municipality/City</label>
                                                                <select class="form-select" name="municipalitycity" required>
                                                                    <option value="" disabled selected>Select Municipality/City</option>
                                                                    <option value="Bais" {{ $motorcycle->municipalitycity == 'Bais' ? 'selected' : '' }}>Bais</option>
                                                                    <option value="Manjuyod" {{ $motorcycle->municipalitycity == 'Manjuyod' ? 'selected' : '' }}>Manjuyod</option>
                                                                    <option value="Bindoy" {{ $motorcycle->municipalitycity == 'Bindoy' ? 'selected' : '' }}>Bindoy</option>
                                                                    <option value="Other" {{ $motorcycle->municipalitycity == 'Other' ? 'selected' : '' }}>Other</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Barangay</label>
                                                                <select class="form-select" name="barangay" required>
                                                                    <option value="" disabled selected>Select Barangay</option>
                                                                    <option value="" disabled selected>Select Barangay</option>
                                                                    <option value="Barangay 1"{{ $motorcycle->barangay == 'Barangay 1' ? 'selected' : '' }}>Barangay 1</option>
                                                                    <option value="Barangay 2"{{ $motorcycle->barangay == 'Barangay 2' ? 'selected' : '' }}>Barangay 2</option>
                                                                    <option value="Barangay 3"{{ $motorcycle->barangay == 'Barangay 3' ? 'selected' : '' }}>Barangay 3</option>
                                                                    <option value="Barangay 4"{{ $motorcycle->barangay == 'Barangay 4' ? 'selected' : '' }}>Barangay 4</option>
                                                                    <option value="Other"{{ $motorcycle->barangay == 'Other' ? 'selected' : '' }}>Other</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <br>
                                                        <hr>

                                                        <h5 class="mb-3">Suspect Personal Information</h5>
                                                        <div class="row g-2">
                                                            <div class="col-md-5">
                                                                <label class="form-label">First Name</label>
                                                                <input type="text" name="suspectfirstname" class="form-control" value="{{$motorcycle->suspectfirstname}}" required>
                                                            </div>

                                                            <div class="col-md-5">
                                                                <label class="form-label">Last Name</label>
                                                                <input type="text" name="suspectlastname" class="form-control" value="{{$motorcycle->suspectlastname}}" required>
                                                            </div>

                                                            <div class="col-md-2">
                                                                <label class="form-label">M.I</label>
                                                                <input type="text" name="suspectmiddlename" class="form-control" value="{{$motorcycle->suspectmiddlename}}" required>
                                                            </div>
                                                        </div>

                                                        <div class="row g-2 mt-3">
                                                            <div class="col-md-5">
                                                                <label class="form-label">Gender</label>
                                                                <select class="form-select" name="suspectgender" required>
                                                                    <option value="" disabled selected>Select Gender</option>
                                                                    <option value="Male" {{ $motorcycle->suspectgender == 'Male' ? 'selected' : '' }}>Male</option>
                                                                    <option value="Female" {{ $motorcycle->suspectgender == 'Female' ? 'selected' : '' }}>Female</option>
                                                                    <option value="Others" {{ $motorcycle->suspectgender == 'Others' ? 'selected' : '' }}>Others</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-5">
                                                                <label class="form-label">Marital Status</label>
                                                                <select class="form-select" name="suspectmaritalstatus" required>
                                                                    <option value="" disabled selected>Select Marital Status</option>
                                                                    <option value="Single" {{ $motorcycle->suspectmaritalstatus == 'Single' ? 'selected' : '' }}>Single</option>
                                                                    <option value="Married" {{ $motorcycle->suspectmaritalstatus == 'Married' ? 'selected' : '' }}>Married</option>
                                                                    <option value="Divorced" {{ $motorcycle->suspectmaritalstatus == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                                                                    <option value="Widowed" {{ $motorcycle->suspectmaritalstatus == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                                                                    <option value="Separated" {{ $motorcycle->suspectmaritalstatus == 'Separated' ? 'selected' : '' }}>Separated</option>
                                                                </select>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <label class="form-label">Age</label>
                                                                <input type="text" name="suspectage" class="form-control" value="{{$motorcycle->suspectage}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="row g-2 mt-3">
                                                            <h6 class="mb-1">Permanent Address</h6>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Province</label>
                                                                <select class="form-select" name="suspectprovince" required>
                                                                    <option value="" disabled selected>Select Province</option>
                                                                     <option value="Negros Oriental" {{ $motorcycle->suspectprovince == 'Negros Oriental' ? 'selected' : '' }}>Negros Oriental</option>
                                                                    <option value="Others" {{ $motorcycle->suspectprovince == 'Others' ? 'selected' : '' }}>Others</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Municipality/City</label>
                                                                <select class="form-select" name="suspectmunicipalitycity" required>
                                                                    <option value="" disabled selected>Select Municipality/City</option>
                                                                    <option value="Bais" {{ $motorcycle->suspectmunicipalitycity == 'Bais' ? 'selected' : '' }}>Bais</option>
                                                                    <option value="Manjuyod" {{ $motorcycle->suspectmunicipalitycity == 'Manjuyod' ? 'selected' : '' }}>Manjuyod</option>
                                                                    <option value="Bindoy" {{ $motorcycle->suspectmunicipalitycity == 'Bindoy' ? 'selected' : '' }}>Bindoy</option>
                                                                    <option value="Other" {{ $motorcycle->suspectmunicipalitycity == 'Other' ? 'selected' : '' }}>Other</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Barangay</label>
                                                                <select class="form-select" name="suspectbarangay" required>
                                                                    <option value="" disabled selected>Select Barangay</option>
                                                                    <option value="Barangay 1"{{ $motorcycle->suspectbarangay == 'Barangay 1' ? 'selected' : '' }}>Barangay 1</option>
                                                                    <option value="Barangay 2"{{ $motorcycle->suspectbarangay == 'Barangay 2' ? 'selected' : '' }}>Barangay 2</option>
                                                                    <option value="Barangay 3"{{ $motorcycle->suspectbarangay == 'Barangay 3' ? 'selected' : '' }}>Barangay 3</option>
                                                                    <option value="Barangay 4"{{ $motorcycle->suspectbarangay == 'Barangay 4' ? 'selected' : '' }}>Barangay 4</option>
                                                                    <option value="Other"{{ $motorcycle->suspectbarangay == 'Other' ? 'selected' : '' }}>Other</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <br>
                                                        <hr>
                                                        <h5 class="mb-3">Case Details</h5>

                                                        <div class="row g-2">
                                                            <div class="col-md-4">
                                                                <label class="form-label">Car Brand - Model</label>
                                                                <input type="text" name="brandmodel" class="form-control" value="{{$motorcycle->brandmodel}}">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Color</label>
                                                                <input type="text" name="color" class="form-control" value="{{$motorcycle->color}}">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Plate No.</label>
                                                                <input type="text" name="plateno" class="form-control" value="{{$motorcycle->plateno}}">
                                                            </div>
                                                        </div>

                                                        <div class="row g-2 mt-3">
                                                            <div class="col-md-4">
                                                                <label class="form-label">Items Recovered</label>
                                                                <input type="text" name="itemrecovered" class="form-control" value="{{$motorcycle->itemrecovered}}">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Facts</label>
                                                                <input type="text" name="facts" class="form-control" value="{{$motorcycle->facts}}">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Case Status</label>
                                                                <select class="form-select" name="casestatus" required>
                                                                    <option value="" disabled selected>Select Case Status</option>
                                                                    <option value="Under Investigation" 
                                                                        {{ in_array($motorcycle->casestatus, ['Under Investigation', 'Under Invetagation', 'Under Invetigation']) ? 'selected' : '' }}>
                                                                        Under Investigation
                                                                    </option>
                                                                    <option value="Filed in Court" {{ $motorcycle->casestatus == 'Filed in Court' ? 'selected' : '' }}>Filed in Court</option>
                                                                    <option value="Closed" {{ $motorcycle->casestatus == 'Closed' ? 'selected' : '' }}>Closed</option>
                                                                    <option value="Other" {{ $motorcycle->casestatus == 'Other' ? 'selected' : '' }}>Other</option>
                                                                </select>
                                                            </div>
                                                            
                                                        </div>
                                                        <div class="row g-2 mt-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label">Place of Incident</label>
                                                                <select class="form-select" name="placeofincident" required>
                                                                    <option value="" disabled selected>Select Place of Incident</option>
                                                                     @foreach($barangays as $barangay)
                                                                        <option value="{{ $barangay->id }}" 
                                                                            {{ $motorcycle->placeofincident == $barangay->id ? 'selected' : '' }}>
                                                                            {{ $barangay->barangay }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">Date of Apprehension</label>
                                                                <input type="date" name="dateofapprehension" class="form-control" value="{{$motorcycle->dateofapprehension}}">
                                                            </div>
                                                        </div>
                                                        <br>
                                                        <hr>
                                                        <h5 class="mb-3">Investigator</h5>
                                                        <div class="row g-2 mb-3">
                                                            <div class="col-md-12">
                                                                <label class="form-label">Police Officer</label>
                                                                <select class="form-select" name="policeofficer" required>
                                                                    <option value="" disabled>Select Police Officer</option>
                                                                    @foreach($officers as $officer)
                                                                        <option value="{{ $officer->id }}" 
                                                                            {{ $motorcycle->policeofficer == $officer->id ? 'selected' : '' }}>
                                                                            {{ ucfirst($officer->firstname) }} {{ ucfirst($officer->middlename) }}. {{ ucfirst($officer->lastname) }} - {{ $officer->rank }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary mt-3 float-end">Update Apprehended Information</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- MAIN ADD MODAL -->
                    <div class="modal fade" id="addtModal" tabindex="-1" aria-labelledby="requestModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-xl">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="requestModalLabel">Illegal Logging Case Information</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <form id="multiStepForm" action="{{route('admin.vehiclecrimes.motorcycle.store')}}" method="POST" enctype="multipart/form-data">
                                        @csrf

                                        <!-- STEP 1 -->
                                        <div class="form-step active">
                                            <h5 class="mb-3">Victem Person's Information</h5>

                                            <div class="row g-2">
                                                <div class="col-md-5">
                                                    <label class="form-label">First Name</label>
                                                    <input type="text" name="firstname" class="form-control" placeholder="Enter first name" required>
                                                </div>

                                                <div class="col-md-5">
                                                    <label class="form-label">Last Name</label>
                                                    <input type="text" name="lastname" class="form-control" placeholder="Enter last name" required>
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label">M.I</label>
                                                    <input type="text" name="middlename" class="form-control" placeholder="Middle Initial" required>
                                                </div>
                                            </div>

                                            <div class="row g-2 mt-3">
                                                <div class="col-md-5">
                                                    <label class="form-label">Gender</label>
                                                    <select class="form-select" name="gender" required>
                                                        <option value="" disabled selected>Select Gender</option>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                        <option value="Others">Others</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-5">
                                                    <label class="form-label">Marital Status</label>
                                                    <select class="form-select" name="maritalstatus" required>
                                                        <option value="" disabled selected>Select Marital Status</option>
                                                        <option value="Single">Single</option>
                                                        <option value="Married">Married</option>
                                                        <option value="Divorced">Divorced</option>
                                                        <option value="Widowed">Widowed</option>
                                                        <option value="Separated">Separated</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">Age</label>
                                                    <input type="text" name="age" class="form-control" placeholder="40" required>
                                                </div>
                                            </div>
                                            <div class="row g-2 mt-3">
                                                <h6 class="mb-1">Permanent Address</h6>
                                                <div class="col-md-4">
                                                    <label class="form-label">Province</label>
                                                    <select class="form-select" name="province" required>
                                                        <option value="" disabled selected>Select Province</option>
                                                        <option value="Negros Oriental">Negros Oriental</option>
                                                        <option value="Others">Others</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Municipality/City</label>
                                                    <select class="form-select" name="municipalitycity" required>
                                                        <option value="" disabled selected>Select Municipality/City</option>
                                                        <option value="Bais">Bais</option>
                                                        <option value="Manjuyod">Manjuyod</option>
                                                        <option value="Bindoy">Bindoy</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Barangay</label>
                                                    <select class="form-select" name="barangay" required>
                                                        <option value="" disabled selected>Select Barangay</option>
                                                        <option value="Barangay 1">Baragnay 1</option>
                                                        <option value="Barangay 2">Barangay 2</option>
                                                        <option value="Barangay 3">Barangay 3</option>
                                                        <option value="Barangay 4">Barangay 4</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <button type="button" class="btn btn-primary mt-3 next-step float-end">Next</button>
                                        </div>

                                        <div class="form-step">
                                            <h5 class="mb-3">Suspect Personal Information</h5>

                                            <div class="row g-2">
                                                <div class="col-md-5">
                                                    <label class="form-label">First Name</label>
                                                    <input type="text" name="suspectfirstname" class="form-control" placeholder="Enter first name" required>
                                                </div>

                                                <div class="col-md-5">
                                                    <label class="form-label">Last Name</label>
                                                    <input type="text" name="suspectlastname" class="form-control" placeholder="Enter last name" required>
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label">M.I</label>
                                                    <input type="text" name="suspectmiddlename" class="form-control" placeholder="Middle Initial" required>
                                                </div>
                                            </div>

                                            <div class="row g-2 mt-3">
                                                <div class="col-md-5">
                                                    <label class="form-label">Gender</label>
                                                    <select class="form-select" name="suspectgender" required>
                                                        <option value="" disabled selected>Select Gender</option>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                        <option value="Others">Others</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-5">
                                                    <label class="form-label">Marital Status</label>
                                                    <select class="form-select" name="suspectmaritalstatus" required>
                                                        <option value="" disabled selected>Select Marital Status</option>
                                                        <option value="Single">Single</option>
                                                        <option value="Married">Married</option>
                                                        <option value="Divorced">Divorced</option>
                                                        <option value="Widowed">Widowed</option>
                                                        <option value="Separated">Separated</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">Age</label>
                                                    <input type="text" name="suspectage" class="form-control" placeholder="40" required>
                                                </div>
                                            </div>
                                            <div class="row g-2 mt-3">
                                                <h6 class="mb-1">Permanent Address</h6>
                                                <div class="col-md-4">
                                                    <label class="form-label">Province</label>
                                                    <select class="form-select" name="suspectprovince" required>
                                                        <option value="" disabled selected>Select Province</option>
                                                        <option value="Negros Oriental">Negros Oriental</option>
                                                        <option value="Others">Others</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Municipality/City</label>
                                                    <select class="form-select" name="suspectmunicipalitycity" required>
                                                        <option value="" disabled selected>Select Municipality/City</option>
                                                        <option value="Bais">Bais</option>
                                                        <option value="Manjuyod">Manjuyod</option>
                                                        <option value="Bindoy">Bindoy</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Barangay</label>
                                                    <select class="form-select" name="suspectbarangay" required>
                                                        <option value="" disabled selected>Select Barangay</option>
                                                        <option value="Barangay 1">Baragnay 1</option>
                                                        <option value="Barangay 2">Barangay 2</option>
                                                        <option value="Barangay 3">Barangay 3</option>
                                                        <option value="Barangay 4">Barangay 4</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <button type="button" class="btn btn-secondary mt-3 prev-step">Back</button>
                                            <button type="button" class="btn btn-primary mt-3 next-step float-end">Next</button>
                                        </div>

                                        <!-- STEP 2 -->
                                        <div class="form-step">
                                            <h5 class="mb-3">Case Details</h5>

                                            <div class="row g-2">
                                                <div class="col-md-4">
                                                    <label class="form-label">Motor Brand - Model</label>
                                                    <input type="text" name="brandmodel" class="form-control" placeholder="Toyota - Camry">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Color</label>
                                                    <input type="text" name="color" class="form-control" placeholder="White">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Plate No.</label>
                                                    <input type="text" name="plateno" class="form-control" placeholder="e.g. 10 pcs lumber, chainsaw">
                                                </div>
                                            </div>

                                            <div class="row g-2 mt-3">
                                                <div class="col-md-4">
                                                    <label class="form-label">Items Recovered</label>
                                                    <input type="text" name="itemrecovered" class="form-control" placeholder="Side Mirror Recoverd">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Facts</label>
                                                    <input type="text" name="facts" class="form-control" placeholder="Motorcycle stolen near market">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Case Status</label>
                                                    <select class="form-select" name="casestatus" required>
                                                        <option value="" disabled selected>Select Case Status</option>
                                                        <option value="Under Investigation">Under Investigation</option>
                                                        <option value="Filed in Court">Filed in Court</option>
                                                        <option value="Closed">Closed</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div>
                                                
                                            </div>
                                            <div class="row g-2 mt-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Place of Incident</label>
                                                    <select class="form-select" name="placeofincident" required>
                                                        <option value="" disabled selected>Select Place of Incident</option>
                                                        @foreach($barangays as $barangay)
                                                            <option value="{{ $barangay->id }}">
                                                                {{ $barangay->barangay }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Date of Apprehension</label>
                                                    <input type="date" name="dateofapprehension" class="form-control" placeholder="e.g 2 sachets, marked money">
                                                </div>
                                            </div>

                                            <button type="button" class="btn btn-secondary mt-3 prev-step">Back</button>
                                            <button type="button" class="btn btn-primary mt-3 next-step float-end">Next</button>
                                        </div>
                                        <!-- STEP 3 -->
                                        <div class="form-step">
                                            <h5 class="mb-3">Investigator</h5>
                                                <div class="col-md-12">
                                                    <label class="form-label">Police Officer</label>
                                                    <select class="form-select" name="policeofficer" required>
                                                        <option value="" disabled selected>Select Police Officer</option>
                                                         @foreach($officers as $officer)
                                                            <option value="{{ $officer->id }}">
                                                                {{ ucfirst($officer->firstname) }} {{ ucfirst($officer->middlename) }} . {{ ucfirst($officer->lastname) }} - {{ $officer->rank }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                            <button type="button" class="btn btn-secondary mt-3 prev-step">Back</button>
                                            <button type="submit" class="btn btn-primary mt-3 float-end">Submit Apprehended Information</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
    <script src="script/toggle.js"></script><!-- SCRIPT LINK TO TOGGLE -->
    <script>
        $(document).ready(function () {
            $('#dataTable').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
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
</html>