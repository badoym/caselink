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
                <h2>List of All Robbery Cases</h2>
                <p class="mb-0 fw-lighter">Overview of reported robbery cases.</p>
                <br>
                <!-- Dashboard Cards -->
                <div class="row g-3">
                    <!-- Illegal Activities -->
                    <div class="col-md">
                        <div class="card p-3 rounded-2 filter-card">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-primary text-white me-3">
                                    <i class="bi-bar-chart-line fs-2"></i> <!-- changed icon -->
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_property_crime}}</h5>
                                    <small class="text-muted">Property Crimes</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gambling -->
                    <div class="col-md">
                        <div class="card p-3 rounded-2 filter-card">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-light text-primary me-3">
                                    <i class="bi-file-earmark-text fs-2"></i> <!-- changed icon -->
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_theft}}</h5>
                                    <small class="text-muted">Theft Cases</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Loose Firearms -->
                    <div class="col-md">
                        <div class="card p-3 rounded-2 filter-card">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-light text-primary me-3">
                                    <i class="bi-file-earmark-text fs-2"></i> <!-- changed icon -->
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_robbery}}</h5>
                                    <small class="text-muted">Robbery Cases</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md">
                        <div class="card p-3 rounded-2 filter-card">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-light text-primary me-3">
                                    <i class="bi-file-earmark-text fs-2"></i> <!-- changed icon -->
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_carnap}}</h5>
                                    <small class="text-muted">Carnap Cases</small>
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
                                <a href="{{route('admin.propertycrimes.theft.index')}}" class="tab-btn " data-status="all">Theft</a>
                                <a href="{{route('admin.propertycrimes.robbery.index')}}" class="tab-btn active" data-status="processing">Robbery</a>
                                <a href="{{route('admin.propertycrimes.carnapping.index')}}" class="tab-btn" data-status="processing">Carnapping</a>
                            </div>

                            <button type="button" class="tab-btn active"  data-bs-toggle="modal" data-bs-target="#addtModal">
                                <i class="bi bi-plus-circle me-1"></i> Add Robbery Complainant
                            </button>
                        </div>
                        <br>
                        <h5 class="fw-semibold text-secondary mb-3">List of Robbery Case Complainants</h5>
                        <div class="border-bottom mb-3"></div>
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
                                @foreach($robberies as $index => $robbery)
                                    <tr class="officer-row" data-status="">
                                        <th scope="row">{{$index+1}}</th>
                                        <td>{{ucfirst($robbery->firstname)}} {{ucfirst($robbery->middlename)}}. {{ucfirst($robbery->lastname)}}</td>
                                        <td>{{$robbery->age}} Years Old</td>
                                        <td>{{ucfirst($robbery->gender)}}</td>
                                        <td>{{ucfirst($robbery->crimecategory)}}</td>
                                        <td>{{ucfirst($robbery->casetype)}}</td>
                                        <td>{{ucfirst($robbery->casestatus)}}</td>
                                        <td>
                                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#viewModa{{$robbery->id}}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{$robbery->id}}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- MAIN VIEW MODAL -->
                                    <div class="modal fade" id="viewModa{{$robbery->id}}" tabindex="-1" aria-hidden="true">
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
                                                                <div class="line-value">{{ $robbery->crimecategory }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Case Status:</div>
                                                                <div class="line-value">{{ $robbery->casestatus }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Offense Committed:</div>
                                                                <div class="line-value">{{ $robbery->casetype }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Blotter Number:</div>
                                                                <div class="line-value">{{ $robbery->blotterno ?? 'N/A' }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Place of Incident:</div>
                                                                <div class="line-value">{{ $robbery->placeofincident_name }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Date of Apprehension:</div>
                                                                <div class="line-value">
                                                                    {{ \Carbon\Carbon::parse($robbery->dateofapprehension)->format('F d, Y') }}
                                                                </div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Time of Arrest:</div>
                                                                <div class="line-value">{{ $robbery->timeofarrest ?? 'N/A' }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Manner of Arrest:</div>
                                                                <div class="line-value">{{ $robbery->mannerofarrest ?? 'N/A' }}</div>
                                                            </div>

                                                            <br>
                                                            <!-- SECTION B -->
                                                            <div class="section-title mt-4">II. REPORTING PERSON</div>

                                                            <div class="line-row">
                                                                <div class="line-label">Full Name:</div>
                                                                <div class="line-value">
                                                                    {{ $robbery->firstname }} {{ $robbery->middlename }} {{ $robbery->lastname }}
                                                                </div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Gender:</div>
                                                                <div class="line-value">{{ $robbery->gender }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Age:</div>
                                                                <div class="line-value"> {{ $robbery->age }} YEARS OLD</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Address:</div>
                                                                <div class="line-value">
                                                                    {{ $robbery->province }}, {{ $robbery->municipalitycity }}, {{ $robbery->barangay }}
                                                                </div>
                                                            </div>

                                                            <br>
                                                            <!-- SECTION C -->
                                                            <div class="section-title mt-4">III. DETAILS OF ARREST</div>

                                                            <div class="line-row">
                                                                <div class="line-label">Item Recovered:</div>
                                                                <div class="line-value">{{ $robbery->itemrecovered }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Facts:</div>
                                                                <div class="line-value">{{ $robbery->facts }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Case Status</div>
                                                                <div class="line-value">{{ $robbery->casestatus }}</div>
                                                            </div>

                                                            <br>
                                                            <!-- SECTION B -->
                                                            <div class="section-title mt-4">IV. PERSON ARRESTED</div>

                                                            <div class="line-row">
                                                                <div class="line-label">Full Name:</div>
                                                                <div class="line-value">
                                                                    @if(
                                                                        $robbery->suspectfirstname === 'Unknown' &&
                                                                        $robbery->suspectmiddlename === 'Unknown' &&
                                                                        $robbery->suspectlastname === 'Unknown'
                                                                    )
                                                                        UNKNOWN
                                                                    @else
                                                                        {{ $robbery->suspectfirstname }}
                                                                        {{ $robbery->suspectmiddlename }}
                                                                        {{ $robbery->suspectlastname }}
                                                                    @endif
                                                                </div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Gender:</div>
                                                                <div class="line-value">{{ $robbery->suspectgender }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Age:</div>
                                                                <div class="line-value">
                                                                    @if(
                                                                        $robbery->suspectage === 'Unknown'
                                                                    )
                                                                        UNKNOWN
                                                                    @else
                                                                        {{ $robbery->suspectage }} YEARS OLD
                                                                    @endif 
                                                                </div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Address:</div>
                                                                <div class="line-value">
                                                                    @if(
                                                                        $robbery->suspectprovince === 'Unknown' &&
                                                                        $robbery->suspectmunicipalitycity === 'Unknown' &&
                                                                        $robbery->suspectbarangay === 'Unknown'
                                                                    )
                                                                        UNKNOWN
                                                                    @else
                                                                        {{ $robbery->suspectprovince }}
                                                                        {{ $robbery->suspectmunicipalitycity }}
                                                                        {{ $robbery->suspectbarangay }}
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <br>
                                                            <br>
                                                            <!-- SECTION D -->
                                                            <div class="section-title mt-4">IV. INVESTIGATING OFFICER</div>

                                                            <div class="line-row">
                                                                <div class="line-label">Police Investigator:</div>
                                                                <div class="line-value">{{ $robbery->officer_firstname }} {{ $robbery->officer_middlename }}. {{ $robbery->officer_lastname }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Rank:</div>
                                                                <div class="line-value">{{ $robbery->officer_rank }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Station:</div>
                                                                <div class="line-value">{{ $robbery->station ?? 'MUNICIPALITY OF MANJUYOD' }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Remarks:</div>
                                                                <div class="line-value">{{ $robbery->remarks ?? 'N/A' }}</div>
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
                                    <div class="modal fade" id="editModal{{$robbery->id}}" tabindex="-1" aria-labelledby="requestModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-xl">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="requestModalLabel">Robbery Case Information</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <form action="{{route('admin.propertycrimes.robbery.update', ['robbery' => $robbery->id])}}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')

                                                        <h5 class="mb-3">Victim’s Personal Information</h5>
                                                        <div class="row g-2">
                                                            <div class="col-md-5">
                                                                <label class="form-label">First Name</label>
                                                                <input type="text" name="firstname" class="form-control" value="{{$robbery->firstname}}" required>
                                                            </div>

                                                            <div class="col-md-5">
                                                                <label class="form-label">Last Name</label>
                                                                <input type="text" name="lastname" class="form-control" value="{{$robbery->lastname}}" required>
                                                            </div>

                                                            <div class="col-md-2">
                                                                <label class="form-label">M.I</label>
                                                                <input type="text" name="middlename" class="form-control" value="{{$robbery->middlename}}" required>
                                                            </div>
                                                        </div>

                                                        <div class="row g-2 mt-3">
                                                            <div class="col-md-5">
                                                                <label class="form-label">Gender</label>
                                                                <select class="form-select" name="gender" required>
                                                                    <option value="" disabled selected>Select Gender</option>
                                                                    <option value="Male" {{ $robbery->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                                                    <option value="Female" {{ $robbery->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                                                    <option value="Others" {{ $robbery->gender == 'Others' ? 'selected' : '' }}>Others</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-5">
                                                                <label class="form-label">Marital Status</label>
                                                                <select class="form-select" name="maritalstatus" required>
                                                                    <option value="" disabled selected>Select Marital Status</option>
                                                                    <option value="Single" {{ $robbery->maritalstatus == 'Single' ? 'selected' : '' }}>Single</option>
                                                                    <option value="Married" {{ $robbery->maritalstatus == 'Married' ? 'selected' : '' }}>Married</option>
                                                                    <option value="Divorced" {{ $robbery->maritalstatus == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                                                                    <option value="Widowed" {{ $robbery->maritalstatus == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                                                                    <option value="Separated" {{ $robbery->maritalstatus == 'Separated' ? 'selected' : '' }}>Separated</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <label class="form-label">Age</label>
                                                                <input type="text" name="age" class="form-control" value="{{$robbery->age}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="row g-2 mt-3">
                                                            <h6 class="mb-1">Permanent Address</h6>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Province</label>
                                                                <select class="form-select" name="province" required>
                                                                    <option value="" disabled selected>Select Province</option>
                                                                    <option value="" disabled>Select Province</option>
                                                                    <option value="Negros Oriental" {{ $robbery->province == 'Negros Oriental' ? 'selected' : '' }}>Negros Oriental</option>
                                                                    <option value="Others" {{ $robbery->province == 'Others' ? 'selected' : '' }}>Others</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Municipality/City</label>
                                                                <select class="form-select" name="municipalitycity" required>
                                                                    <option value="" disabled selected>Select Municipality/City</option>
                                                                    <option value="Bais" {{ $robbery->municipalitycity == 'Bais' ? 'selected' : '' }}>Bais</option>
                                                                    <option value="Manjuyod" {{ $robbery->municipalitycity == 'Manjuyod' ? 'selected' : '' }}>Manjuyod</option>
                                                                    <option value="Bindoy" {{ $robbery->municipalitycity == 'Bindoy' ? 'selected' : '' }}>Bindoy</option>
                                                                    <option value="Other" {{ $robbery->municipalitycity == 'Other' ? 'selected' : '' }}>Other</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Barangay</label>
                                                                <select class="form-select" name="barangay" required>
                                                                    <option value="" disabled selected>Select Barangay</option>
                                                                    <option value="Barangay 1"{{ $robbery->barangay == 'Barangay 1' ? 'selected' : '' }}>Barangay 1</option>
                                                                    <option value="Barangay 2"{{ $robbery->barangay == 'Barangay 2' ? 'selected' : '' }}>Barangay 2</option>
                                                                    <option value="Barangay 3"{{ $robbery->barangay == 'Barangay 3' ? 'selected' : '' }}>Barangay 3</option>
                                                                    <option value="Barangay 4"{{ $robbery->barangay == 'Barangay 4' ? 'selected' : '' }}>Barangay 4</option>
                                                                    <option value="Other"{{ $robbery->barangay == 'Other' ? 'selected' : '' }}>Other</option>
                                                                    <option value="Other">Other</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <br>
                                                        <hr>

                                                        <h5 class="mb-3">Suspect Personal Information</h5>
                                                        <div class="row g-2">
                                                            <div class="col-md-5">
                                                                <label class="form-label">First Name</label>
                                                                <input type="text" name="suspectfirstname" class="form-control" value="{{$robbery->suspectfirstname}}" required>
                                                            </div>

                                                            <div class="col-md-5">
                                                                <label class="form-label">Last Name</label>
                                                                <input type="text" name="suspectlastname" class="form-control" value="{{$robbery->suspectlastname}}" required>
                                                            </div>

                                                            <div class="col-md-2">
                                                                <label class="form-label">M.I</label>
                                                                <input type="text" name="suspectmiddlename" class="form-control" value="{{$robbery->suspectmiddlename}}" required>
                                                            </div>
                                                        </div>

                                                        <div class="row g-2 mt-3">
                                                            <div class="col-md-5">
                                                                <label class="form-label">Gender</label>
                                                                <select class="form-select" name="suspectgender" required>
                                                                    <option value="" disabled selected>Select Gender</option>
                                                                    <option value="Male" {{ $robbery->suspectgender == 'Male' ? 'selected' : '' }}>Male</option>
                                                                    <option value="Female" {{ $robbery->suspectgender == 'Female' ? 'selected' : '' }}>Female</option>
                                                                    <option value="Others" {{ $robbery->suspectgender == 'Others' ? 'selected' : '' }}>Others</option>
                                                                    <option value="Unknown" {{ $robbery->suspectgender == 'Unknown' ? 'selected' : '' }}>Unknown</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-5">
                                                                <label class="form-label">Marital Status</label>
                                                                <select class="form-select" name="suspectmaritalstatus" required>
                                                                    <option value="" disabled selected>Select Marital Status</option>
                                                                    <option value="Single" {{ $robbery->suspectmaritalstatus == 'Single' ? 'selected' : '' }}>Single</option>
                                                                    <option value="Married" {{ $robbery->suspectmaritalstatus == 'Married' ? 'selected' : '' }}>Married</option>
                                                                    <option value="Divorced" {{ $robbery->suspectmaritalstatus == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                                                                    <option value="Widowed" {{ $robbery->suspectmaritalstatus == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                                                                    <option value="Separated" {{ $robbery->suspectmaritalstatus == 'Separated' ? 'selected' : '' }}>Separated</option>
                                                                    <option value="Unknown" {{ $robbery->suspectmaritalstatus == 'Unknown' ? 'selected' : '' }}>Unknown</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <label class="form-label">Age</label>
                                                                <input type="text" name="suspectage" class="form-control" value="{{$robbery->suspectage}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="row g-2 mt-3">
                                                            <h6 class="mb-1">Permanent Address</h6>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Province</label>
                                                                <select class="form-select" name="suspectprovince" required>
                                                                    <option value="" disabled selected>Select Province</option>
                                                                    <option value="Negros Oriental" {{ $robbery->suspectprovince == 'Negros Oriental' ? 'selected' : '' }}>Negros Oriental</option>
                                                                    <option value="Others" {{ $robbery->suspectprovince == 'Others' ? 'selected' : '' }}>Others</option>
                                                                    <option value="Unknown" {{ $robbery->suspectprovince == 'Unknown' ? 'selected' : '' }}>Unknown</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Municipality/City</label>
                                                                <select class="form-select" name="suspectmunicipalitycity" required>
                                                                    <option value="" disabled selected>Select Municipality/City</option>
                                                                    <option value="Bais" {{ $robbery->suspectmunicipalitycity == 'Bais' ? 'selected' : '' }}>Bais</option>
                                                                    <option value="Manjuyod" {{ $robbery->suspectmunicipalitycity == 'Manjuyod' ? 'selected' : '' }}>Manjuyod</option>
                                                                    <option value="Bindoy" {{ $robbery->suspectmunicipalitycity == 'Bindoy' ? 'selected' : '' }}>Bindoy</option>
                                                                    <option value="Other" {{ $robbery->suspectmunicipalitycity == 'Other' ? 'selected' : '' }}>Other</option>
                                                                    <option value="Unknown" {{ $robbery->suspectmunicipalitycity == 'Unknown' ? 'selected' : '' }}>Unknown</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Barangay</label>
                                                                <select class="form-select" name="suspectbarangay" required>
                                                                    <option value="" disabled selected>Select Barangay</option>
                                                                    <option value="Barangay 1"{{ $robbery->suspectbarangay == 'Barangay 1' ? 'selected' : '' }}>Barangay 1</option>
                                                                    <option value="Barangay 2"{{ $robbery->suspectbarangay == 'Barangay 2' ? 'selected' : '' }}>Barangay 2</option>
                                                                    <option value="Barangay 3"{{ $robbery->suspectbarangay == 'Barangay 3' ? 'selected' : '' }}>Barangay 3</option>
                                                                    <option value="Barangay 4"{{ $robbery->suspectbarangay == 'Barangay 4' ? 'selected' : '' }}>Barangay 4</option>
                                                                    <option value="Other"{{ $robbery->suspectbarangay == 'Other' ? 'selected' : '' }}>Other</option>
                                                                    <option value="Unknown"{{ $robbery->suspectbarangay == 'Unknown' ? 'selected' : '' }}>Unknown</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <br>
                                                        <hr>

                                                        <h5 class="mb-3">Case Details</h5>
                                                        <div class="row g-2">
                                                            <div class="col-md-12">
                                                                <label class="form-label">Item Recovered</label>
                                                                <input type="text" name="itemrecovered" class="form-control" value="{{$robbery->itemrecovered}}">
                                                            </div>
                                                        </div>

                                                        <div class="row g-2 mt-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label">Facts</label>
                                                                <input type="text" name="facts" class="form-control" value="{{$robbery->facts}}">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">Case Status</label>
                                                                <select class="form-select" name="casestatus" required>
                                                                    <option value="" disabled selected>Select Case Status</option>
                                                                    <option value="Under Investigation" 
                                                                        {{ in_array($robbery->casestatus, ['Under Investigation', 'Under Invetagation', 'Under Invetigation']) ? 'selected' : '' }}>
                                                                        Under Investigation
                                                                    </option>
                                                                    <option value="Filed in Court" {{ $robbery->casestatus == 'Filed in Court' ? 'selected' : '' }}>Filed in Court</option>
                                                                    <option value="Closed" {{ $robbery->casestatus == 'Closed' ? 'selected' : '' }}>Closed</option>
                                                                    <option value="Other" {{ $robbery->casestatus == 'Other' ? 'selected' : '' }}>Other</option>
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
                                                                            {{ $robbery->placeofincident == $barangay->id ? 'selected' : '' }}>
                                                                            {{ $barangay->barangay }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">Date of Apprehension</label>
                                                                <input type="date" name="dateofapprehension" class="form-control" value="{{$robbery->dateofapprehension}}">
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
                                                                            {{ $robbery->policeofficer == $officer->id ? 'selected' : '' }}>
                                                                            {{ ucfirst($officer->firstname) }} {{ ucfirst($officer->middlename) }}. {{ ucfirst($officer->lastname) }} - {{ $officer->rank }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary mt-3 float-end">Update Robbery Complainant</button>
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
                                    <h5 class="modal-title" id="requestModalLabel">Robbery Case Information</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <form id="multiStepForm" action="{{route('admin.propertycrimes.robbery.store')}}" method="POST" enctype="multipart/form-data">
                                        @csrf

                                        <!-- STEP 1 -->
                                        <div class="form-step active">
                                            <h5 class="mb-3">Victim’s Personal Information</h5>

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
                                                        <option value="Barangay 1">Barangay 1</option>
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
                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input" type="checkbox" id="unknownSwitch">
                                                <label class="form-check-label fw-semibold" for="unknownSwitch">
                                                    Mark all information as <span class="text-danger">Unknown</span>
                                                </label>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-md-5">
                                                    <label class="form-label">First Name</label>
                                                    <input type="text" name="suspectfirstname" class="form-control suspect-field" placeholder="Enter first name" required>
                                                </div>

                                                <div class="col-md-5">
                                                    <label class="form-label">Last Name</label>
                                                    <input type="text" name="suspectlastname" class="form-control suspect-field" placeholder="Enter last name" required>
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label">M.I</label>
                                                    <input type="text" name="suspectmiddlename" class="form-control suspect-field" placeholder="Middle Initial" required>
                                                </div>
                                            </div>

                                            <div class="row g-2 mt-3">
                                                <div class="col-md-5">
                                                    <label class="form-label">Gender</label>
                                                    <select class="form-select suspect-field" name="suspectgender" required>
                                                        <option value="" disabled selected>Select Gender</option>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                        <option value="Others">Others</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-5">
                                                    <label class="form-label">Marital Status</label>
                                                    <select class="form-select suspect-field" name="suspectmaritalstatus" required>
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
                                                    <input type="text" name="suspectage" class="form-control suspect-field" placeholder="40" required>
                                                </div>
                                            </div>
                                            <div class="row g-2 mt-3">
                                                <h6 class="mb-1">Permanent Address</h6>
                                                <div class="col-md-4">
                                                    <label class="form-label">Province</label>
                                                    <select class="form-select suspect-field" name="suspectprovince" required>
                                                        <option value="" disabled selected>Select Province</option>
                                                        <option value="Negros Oriental">Negros Oriental</option>
                                                        <option value="Others">Others</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Municipality/City</label>
                                                    <select class="form-select suspect-field" name="suspectmunicipalitycity" required>
                                                        <option value="" disabled selected>Select Municipality/City</option>
                                                        <option value="Bais">Bais</option>
                                                        <option value="Manjuyod">Manjuyod</option>
                                                        <option value="Bindoy">Bindoy</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Barangay</label>
                                                    <select class="form-select suspect-field" name="suspectbarangay" required>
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
                                                <div class="col-md-12">
                                                    <label class="form-label">Item Recovered</label>
                                                    <input type="text" name="itemrecovered" class="form-control" placeholder="Cellphone Recovered">
                                                </div>
                                            </div>

                                            <div class="row g-2 mt-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Facts</label>
                                                    <input type="text" name="facts" class="form-control" placeholder="House robbery involving stolen personal belongings">
                                                </div>
                                                <div class="col-md-6">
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
                                            <button type="submit" class="btn btn-primary mt-3 float-end">Submit Complainant Record</button>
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
    <script>
        document.getElementById('unknownSwitch').addEventListener('change', function () {
            const fields = document.querySelectorAll('.suspect-field');

            if (this.checked) {
                fields.forEach(field => {
                    if (field.tagName === 'SELECT') {
                        let option = document.createElement("option");
                        option.value = "Unknown";
                        option.text = "Unknown";
                        option.selected = true;
                        field.appendChild(option);
                    } else {
                        field.value = 'Unknown';
                    }
                    field.setAttribute('readonly', true); // ✅ readonly ra
                });
            } else {
                fields.forEach(field => {
                    field.removeAttribute('readonly');
                    field.value = '';
                });
            }
        });
    </script>
</html>