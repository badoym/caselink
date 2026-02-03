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
                <h2>List Police Officers</h2>
                <p class="mb-0 fw-lighter">List of police officers with corresponding case load</p>
                <br>
                <!-- Dashboard Cards -->
                <div class="row g-3">
                    <div class="col-md">
                        <div class="card p-3 rounded-2 filter-card" data-status="all">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-primary text-white me-3">
                                    <i class="bi-people"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_officers}}</h5>
                                    <small class="text-muted">Total Police Officer</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md">
                        <div class="card p-3 rounded-2 filter-card" data-status="Active">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-success text-white me-3">
                                    <i class="bi-person-check"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_active_officers}}</h5>
                                    <small class="text-muted">Total Active Police</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md">
                        <div class="card p-3 rounded-2 filter-card" data-status="Reassigned">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-secondary text-white me-3">
                                    <i class="bi-person-check"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_reassigned_officers}}</h5>
                                    <small class="text-muted">Total Reassigned Police</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md">
                        <div class="card p-3 rounded-2 filter-card" data-status="Retired">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-danger text-white me-3">
                                    <i class="bi-person-x"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_retired_officers}}</h5>
                                    <small class="text-muted">Total Retired Police</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                            <div class="semester-switches d-flex gap-4 align-items-center" style="background-color:transparent"></div>

                            <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">

                                <button type="button" class="tab-btn active" data-bs-toggle="modal" data-bs-target="#addtModal">
                                    <i class="bi bi-plus-circle me-1"></i> Add New Police Officer
                                </button>
                            </div>
                        </div>
                        <br>
                        <table id="dataTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Full Name</th>
                                    <th scope="col">Rank</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Gender</th>
                                    <th scope="col">Contact No.</th>
                                    <th scope="col">Case Load</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($officers as $index => $officer)
                                    <tr class="officer-row" data-status="{{ $officer->status }}">
                                        <th scope="row">{{$index+1}}</th>
                                        <td>{{ ucwords($officer->firstname) }} {{ ucwords($officer->middlename) }}. {{ ucwords($officer->lastname) }} {{ ucwords($officer->suffix) }}</td>
                                        <td>{{ $officer->rank}}</td>
                                        <td>{{ $officer->status}}</td>

                                        <td>{{ $officer->gender}}</td>
                                        <td>{{ $officer->contactnumber}}</td>
                                        <td>
                                            {{
                                                $officer->marijuanas_count +
                                                $officer->methamphetamines_count +
                                                $officer->gamblings_count +
                                                $officer->firearms_count +
                                                $officer->loggings_count +
                                                $officer->fishings_count +
                                                $officer->thefts_count +
                                                $officer->robberies_count +
                                                $officer->carnaps_count +
                                                $officer->motorcycles_count +
                                                $officer->rapes_count +
                                                $officer->murders_count +
                                                $officer->homicides_count +
                                                $officer->injuries_count +
                                                $officer->wanted_people_count +
                                                $officer->most_wanted_people_count
                                            }}
                                        </td>

                                        <td>
                                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal{{ $officer->id }}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $officer->id }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- MAIN VIEW MODAL - BETTER DESIGN -->
                                    <div class="modal fade" id="viewModal{{ $officer->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-xl">
                                            <div class="modal-content shadow border-0">

                                                <!-- HEADER -->
                                                <div class="modal-header bg-primary text-white py-3">
                                                    <h5 class="modal-title fw-semibold">
                                                        <i class="bi bi-shield-check me-2"></i> Police Officer Profile
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body p-4">
                                                    <div class="row g-4">
                                                        <!-- LEFT PROFILE CARD -->
                                                        <div class="col-md-4">
                                                            <div class="card shadow-sm rounded-4 border-0">
                                                                <div class="card-body text-center p-4">
                                                                    <img src="{{ asset('storage/'.$officer->image) }}"
                                                                        class="rounded-circle shadow mb-3"
                                                                        style="width: 180px; height: 180px; object-fit: cover;">
                                                                    <h4 class="fw-bolder text-uppercase">
                                                                        {{ $officer->firstname }} {{ $officer->middlename }}. {{ $officer->lastname }}
                                                                    </h4>
                                                                    <p class="text-muted mb-1 text-uppercase small">
                                                                        <i class="bi bi-star me-1"></i>{{ $officer->rank ?? 'RANK N/A' }}
                                                                    </p>
                                                                    <p class="mt-2">
                                                                        @switch($officer->status)
                                                                            @case(0)<span class="badge bg-warning text-dark px-3 py-2">PENDING</span>@break
                                                                            @case(1)<span class="badge bg-info px-3 py-2">PROCESSING</span>@break
                                                                            @case(2)<span class="badge bg-primary px-3 py-2">COMPLETED</span>@break
                                                                            @case(3)<span class="badge bg-success px-3 py-2">ACTIVE</span>@break
                                                                            @case(4)<span class="badge bg-danger px-3 py-2">RETIRED</span>@break
                                                                        @endswitch
                                                                    </p>
                                                                    <hr>
                                                                    <div class="text-start small">
                                                                        <p class="mb-1"><i class="bi bi-phone me-2"></i>{{ strtoupper($officer->contactnumber) }}</p>
                                                                        <p class="mb-0"><i class="bi bi-envelope me-2"></i>{{ strtoupper($officer->email) }}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- RIGHT SIDE DETAILS -->
                                                        <div class="col-md-8">
                                                            <!-- SECTION: PERSONAL INFO -->
                                                            <div class="card shadow-sm rounded-4 border-0 mb-3">
                                                                <div class="card-header bg-light fw-bold text-primary">
                                                                    <i class="bi bi-person-lines-fill me-2"></i>Personal Information
                                                                </div>
                                                                <div class="card-body">
                                                                    <div class="row mb-2">
                                                                        <div class="col-md-6"><strong>Gender:</strong> {{ strtoupper($officer->gender) }}</div>
                                                                        <div class="col-md-6"><strong>Date of Birth:</strong> {{ \Carbon\Carbon::parse($officer->dateofbirth)->format('F d, Y') }}</div>
                                                                    </div>
                                                                    <div class="row mb-2">
                                                                        <div class="col-md-6"><strong>Contact Number:</strong> {{ strtoupper($officer->contactnumber) }}</div>
                                                                        <div class="col-md-6"><strong>Email:</strong> {{ strtoupper($officer->emailaddress) }}</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- SECTION: PROFESSIONAL INFO -->
                                                            <div class="card shadow-sm rounded-4 border-0 mb-3">
                                                                <div class="card-header bg-light fw-bold text-primary">
                                                                    <i class="bi bi-briefcase me-2"></i>Professional Details
                                                                </div>
                                                                <div class="card-body">
                                                                    <div class="row mb-2">
                                                                        <div class="col-md-6"><strong>ID Number:</strong> {{ strtoupper($officer->idnumber) }}</div>
                                                                        <div class="col-md-6"><strong>Rank:</strong> {{ strtoupper($officer->rank) }}</div>
                                                                    </div>
                                                                    <div class="row mb-2">
                                                                        <div class="col-md-6"><strong>Assigned Station:</strong> {{ strtoupper($officer->assigned_station ?? 'N/A') }}</div>
                                                                        <div class="col-md-6"><strong>Status:</strong> {{ strtoupper($officer->status) }}</div>
                                                                    </div>
                                                                    <div class="row mb-2">
                                                                        <div class="col-md-12"><strong>Cases Handled:</strong> {{ $officer->cases_handled ?? 0 }}</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- SECTION: EMERGENCY CONTACT -->
                                                            <div class="card shadow-sm rounded-4 border-0">
                                                                <div class="card-header bg-light fw-bold text-danger">
                                                                    <i class="bi bi-exclamation-triangle me-2"></i>Emergency Contact
                                                                </div>
                                                                <div class="card-body">

                                                                    <div class="row mb-2">
                                                                        <div class="col-md-6"><strong>Contact Person:</strong> {{ strtoupper($officer->emergencycontactperson) }}</div>
                                                                        <div class="col-md-6"><strong>Contact Number:</strong> {{ strtoupper($officer->emergencycontactnumber) }}</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- MAIN EDIT MODAL -->
                                    <div class="modal fade" id="editModal{{ $officer->id }}" tabindex="-1" aria-labelledby="requestModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-xl">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="requestModalLabel">Police Officer Information</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <form action="{{ route('admin.policeofficer.update', ['officer' => $officer->id]) }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')

                                                        <!-- PERSONAL INFORMATION -->
                                                        <h5 class="mb-3">Personal Information</h5>

                                                        <div class="row g-2">
                                                            <div class="col-md-4">
                                                                <label class="form-label">First Name</label>
                                                                <input type="text" name="firstname" class="form-control" value="{{ $officer->firstname }}" required>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label class="form-label">Last Name</label>
                                                                <input type="text" name="lastname" class="form-control" value="{{ $officer->lastname }}" required>
                                                            </div>

                                                            <div class="col-md-2">
                                                                <label class="form-label">M.I</label>
                                                                <input type="text" name="middlename" class="form-control" value="{{ $officer->middlename }}">
                                                            </div>

                                                            <div class="col-md-2">
                                                                <label class="form-label">Suffix</label>
                                                                <input type="text" name="suffix" class="form-control" value="{{ $officer->suffix }}">
                                                            </div>
                                                        </div>

                                                        <div class="row g-2 mt-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label">Gender</label>
                                                                <select class="form-select" name="gender" required>
                                                                    <option value="" disabled>Select Gender</option>
                                                                    <option value="Male" {{ $officer->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                                                    <option value="Female" {{ $officer->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                                                    <option value="Others" {{ $officer->gender == 'Others' ? 'selected' : '' }}>Others</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label class="form-label">Date of Birth</label>
                                                                <input type="date" name="dateofbirth" class="form-control" value="{{ $officer->dateofbirth }}">
                                                            </div>
                                                        </div>

                                                        <div class="row g-2 mt-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label">Contact Number</label>
                                                                <input type="number" name="contactnumber" class="form-control" value="{{ $officer->contactnumber }}">
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label class="form-label">Email Address</label>
                                                                <input type="email" name="emailaddress" class="form-control" value="{{ $officer->emailaddress }}" required>
                                                            </div>
                                                        </div>

                                                        <div class="row g-2 mt-3">
                                                            <div class="col-md-12">
                                                                <label class="form-label">Status</label>
                                                                <select class="form-select" name="status" required>
                                                                    <option value="" disabled>Select Status</option>
                                                                    <option value="Active" {{ $officer->status == 'Active' ? 'selected' : '' }}>Active</option>
                                                                    <option value="Retired" {{ $officer->status == 'Retired' ? 'selected' : '' }}>Retired</option>
                                                                    <option value="Reassigned" {{ $officer->status == 'Reassigned' ? 'selected' : '' }}>Reassigned</option>
                                                                </select>
                                                            </div>
                                                        </div>


                                                        <!-- PROFESSIONAL DETAILS -->
                                                        <h5 class="mt-4 mb-3">Professional Details</h5>

                                                        <div class="row g-2">
                                                            <div class="col-md-6">
                                                                <label class="form-label">ID Number</label>
                                                                <input type="text" name="idnumber" class="form-control" value="{{ $officer->idnumber }}" required>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label class="form-label">Rank</label>
                                                                <select class="form-select" name="rank" required>
                                                                    <option value="" disabled>Select Rank</option>

                                                                    <option value="Police Officer I (PO1)" {{ $officer->rank == 'Police Officer I (PO1)' ? 'selected' : '' }}>Police Officer I (PO1)</option>
                                                                    <option value="Police Officer II (PO2)" {{ $officer->rank == 'Police Officer II (PO2)' ? 'selected' : '' }}>Police Officer II (PO2)</option>
                                                                    <option value="Police Officer III (PO3)" {{ $officer->rank == 'Police Officer III (PO3)' ? 'selected' : '' }}>Police Officer III (PO3)</option>

                                                                    <option value="Senior Police Officer I (SPO1)" {{ $officer->rank == 'Senior Police Officer I (SPO1)' ? 'selected' : '' }}>Senior Police Officer I (SPO1)</option>
                                                                    <option value="Senior Police Officer II (SPO2)" {{ $officer->rank == 'Senior Police Officer II (SPO2)' ? 'selected' : '' }}>Senior Police Officer II (SPO2)</option>
                                                                    <option value="Senior Police Officer III (SPO3)" {{ $officer->rank == 'Senior Police Officer III (SPO3)' ? 'selected' : '' }}>Senior Police Officer III (SPO3)</option>
                                                                    <option value="Senior Police Officer IV (SPO4)" {{ $officer->rank == 'Senior Police Officer IV (SPO4)' ? 'selected' : '' }}>Senior Police Officer IV (SPO4)</option>

                                                                    <option value="Police Inspector (PINSP)" {{ $officer->rank == 'Police Inspector (PINSP)' ? 'selected' : '' }}>Police Inspector (PINSP)</option>
                                                                    <option value="Police Senior Inspector (PS/INSP)" {{ $officer->rank == 'Police Senior Inspector (PS/INSP)' ? 'selected' : '' }}>Police Senior Inspector (PS/INSP)</option>
                                                                    <option value="Police Chief Inspector (PC/INSP)" {{ $officer->rank == 'Police Chief Inspector (PC/INSP)' ? 'selected' : '' }}>Police Chief Inspector (PC/INSP)</option>

                                                                    <option value="Police Superintendent (PSUPT)" {{ $officer->rank == 'Police Superintendent (PSUPT)' ? 'selected' : '' }}>Police Superintendent (PSUPT)</option>
                                                                    <option value="Police Senior Superintendent (PS/SUPT)" {{ $officer->rank == 'Police Senior Superintendent (PS/SUPT)' ? 'selected' : '' }}>Police Senior Superintendent (PS/SUPT)</option>
                                                                    <option value="Police Chief Superintendent (PC/SUPT)" {{ $officer->rank == 'Police Chief Superintendent (PC/SUPT)' ? 'selected' : '' }}>Police Chief Superintendent (PC/SUPT)</option>

                                                                    <option value="Police Director (PDIR)" {{ $officer->rank == 'Police Director (PDIR)' ? 'selected' : '' }}>Police Director (PDIR)</option>
                                                                    <option value="Police Deputy Director General (PDDGEN)" {{ $officer->rank == 'Police Deputy Director General (PDDGEN)' ? 'selected' : '' }}>Police Deputy Director General (PDDGEN)</option>
                                                                    <option value="Police Director General (PDGEN)" {{ $officer->rank == 'Police Director General (PDGEN)' ? 'selected' : '' }}>Police Director General (PDGEN)</option>
                                                                </select>
                                                            </div>
                                                        </div>


                                                        <!-- OTHER DETAILS -->
                                                        <h5 class="mt-4 mb-3">Other Information</h5>

                                                        <label class="form-label">Upload Picture</label>
                                                        <input type="file" name="image" class="form-control" accept="image/*">
                                                        <small class="text-muted">Leave blank if you don't want to change the image</small>

                                                        <div class="row g-2 mt-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label">Emergency Contact Person</label>
                                                                <input type="text" name="emergencycontactperson" class="form-control" value="{{ $officer->emergencycontactperson }}" required>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label class="form-label">Emergency Contact Number</label>
                                                                <input type="number" name="emergencycontactnumber" class="form-control" value="{{ $officer->emergencycontactnumber }}" required>
                                                            </div>
                                                        </div>

                                                        <button type="submit" class="btn btn-primary mt-4 float-end">Update Police Information</button>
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
                                    <h5 class="modal-title" id="requestModalLabel">Police Officer Information</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <form id="multiStepForm" action="{{route('admin.policeofficer.store')}}" method="POST" enctype="multipart/form-data">
                                        @csrf

                                        <!-- STEP 1 -->
                                        <div class="form-step active">
                                            <h5 class="mb-3">Personal Information</h5>

                                            <div class="row g-2">
                                                <div class="col-md-4">
                                                    <label class="form-label">First Name</label>
                                                    <input type="text" name="firstname" class="form-control" placeholder="Enter first name" required>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label">Last Name</label>
                                                    <input type="text" name="lastname" class="form-control" placeholder="Enter last name" required>
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label">M.I</label>
                                                    <input type="text" name="middlename" class="form-control" placeholder="Middle Initial" required>
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label">Suffix</label>
                                                    <input type="text" name="suffix" class="form-control" placeholder="e.g. Jr., Sr., III">
                                                </div>
                                            </div>

                                            <div class="row g-2 mt-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Gender</label>
                                                    <select class="form-select" name="gender" required>
                                                        <option value="" disabled selected>Select Gender</option>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                        <option value="Others">Others</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Date of Birth</label>
                                                    <input type="date" name="dateofbirth" class="form-control" required>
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

                                            <div class="row g-2 mt-3">
                                                <div class="col-md-12">
                                                    <label class="form-label">Status</label>
                                                    <select class="form-select" name="status" required>
                                                        <option value="" disabled selected>Select Status</option>
                                                        <option value="Active">Active</option>
                                                        <option value="Retired">Retired</option>
                                                        <option value="Reassigned">Reassigned</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <button type="button" class="btn btn-primary mt-3 next-step float-end">Next</button>
                                        </div>

                                        <!-- STEP 2 -->
                                        <div class="form-step">
                                            <h5 class="mb-3">Professional Details</h5>

                                            <div class="row g-2">
                                                <div class="col-md-6">
                                                    <label class="form-label">ID Number</label>
                                                    <input type="text" name="idnumber" class="form-control" placeholder="Enter police ID number" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Rank</label>
                                                    <select class="form-select" name="rank" required>
                                                        <option value="" disabled selected>Select Rank</option>
                                                        <option>Police Officer I (PO1)</option>
                                                        <option>Police Officer II (PO2)</option>
                                                        <option>Police Officer III (PO3)</option>
                                                        <option>Senior Police Officer I (SPO1)</option>
                                                        <option>Senior Police Officer II (SPO2)</option>
                                                        <option>Senior Police Officer III (SPO3)</option>
                                                        <option>Senior Police Officer IV (SPO4)</option>
                                                        <option>Police Inspector (PINSP)</option>
                                                        <option>Police Senior Inspector (PS/INSP)</option>
                                                        <option>Police Chief Inspector (PC/INSP)</option>
                                                        <option>Police Superintendent (PSUPT)</option>
                                                        <option>Police Senior Superintendent (PS/SUPT)</option>
                                                        <option>Police Chief Superintendent (PC/SUPT)</option>
                                                        <option>Police Director (PDIR)</option>
                                                        <option>Police Deputy Director General (PDDGEN)</option>
                                                        <option>Police Director General (PDGEN)</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <button type="button" class="btn btn-secondary mt-3 prev-step">Back</button>
                                            <button type="button" class="btn btn-primary mt-3 next-step float-end">Next</button>
                                        </div>

                                        <!-- STEP 3 -->
                                        <div class="form-step">
                                            <h5 class="mb-3">Other Useful Info</h5>

                                            <label class="form-label">Upload Picture</label>
                                            <input type="file" name="image" class="form-control" accept="image/*">

                                            <div class="row g-2 mt-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Emergency Contact Person</label>
                                                    <input type="text" name="emergencycontactperson" class="form-control" placeholder="Full name" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Emergency Contact Number</label>
                                                    <input type="number" name="emergencycontactnumber" class="form-control" placeholder="e.g. 09123456789" required>
                                                </div>
                                            </div>

                                            <button type="button" class="btn btn-secondary mt-3 prev-step">Back</button>
                                            <button type="submit" class="btn btn-primary mt-3 float-end">Submit Police Information</button>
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

</html>