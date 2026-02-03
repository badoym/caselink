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
                <h2>List of All Drug Cases</h2>
                <p class="mb-0 fw-lighter">Overview of Police Force Activity</p>
                <br>
                <!-- Dashboard Cards -->
                <div class="row g-3">
                    <div class="col-md">
                        <div class="card p-3 rounded-2 filter-card">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-primary text-white me-3">
                                     <i class="bi-shield-exclamation"></i> <!-- changed icon -->
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_drugs}}</h5>
                                    <small class="text-muted">No. of Drug Cases</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md">
                        <div class="card p-3 rounded-2 filter-card">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-danger text-white me-3">
                                     <i class="bi-capsule"></i> <!-- changed icon -->
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_methamphetamin}}</h5>
                                    <small class="text-muted">No. of Methamphetamine Cases</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md">
                        <div class="card p-3 rounded-2 filter-card">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-secondary text-white me-3">
                                    <i class="bi-capsule"></i> <!-- changed icon -->
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{$total_marijuana}}</h5>
                                    <small class="text-muted">No. of Marijuana Cases</small>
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
                                <a href="{{route('admin.drugs.all.index')}}" class="tab-btn active" data-status="all">All Cases</a>
                                <a href="{{route('admin.drugs.methamphetamine.index')}}" class="tab-btn" data-status="processing">Methamphetamine</a>
                                <a href="{{route('admin.drugs.marijuana.index')}}" class="tab-btn" data-status="release">Marijuana</a>
                            </div>

                            <button type="button" class="tab-btn active"  data-bs-toggle="modal" data-bs-target="#addtModal">
                                <i class="bi bi-plus-circle me-1"></i> Add Apprehended Person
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
                                @foreach($drugs as $index => $drug)
                                    <tr class="officer-row" data-status="">
                                        <th scope="row">{{$index+1}}</th>
                                        <td>{{ucfirst($drug->firstname)}} {{ucfirst($drug->middlename)}}. {{ucfirst($drug->lastname)}}</td>
                                        <td>{{$drug->age}} Years Old</td>
                                        <td>{{ucfirst($drug->gender)}}</td>
                                        <td>{{ucfirst($drug->crimecategory)}}</td>
                                        <td>{{ucfirst($drug->drugtype)}}</td>
                                        <td>{{ucfirst($drug->casestatus)}}</td>
                                        <td>
                                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal{{ $drug->id }}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $drug->id }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- MAIN VIEW MODAL -->
                                    <div class="modal fade" id="viewModal{{ $drug->id }}" tabindex="-1" aria-hidden="true">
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
                                                                <div class="line-value">{{ $drug->crimecategory }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Case Status:</div>
                                                                <div class="line-value">{{ $drug->casestatus }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Offense Committed:</div>
                                                                <div class="line-value">{{ $drug->drugtype }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Blotter Number:</div>
                                                                <div class="line-value">{{ $drug->blotterno ?? 'N/A' }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Place of Incident:</div>
                                                                <div class="line-value">{{ $drug->placeofincident_name }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Date of Apprehension:</div>
                                                                <div class="line-value">
                                                                    {{ \Carbon\Carbon::parse($drug->dateofapprehension)->format('F d, Y') }}
                                                                </div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Time of Arrest:</div>
                                                                <div class="line-value">{{ $drug->timeofarrest ?? 'N/A' }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Manner of Arrest:</div>
                                                                <div class="line-value">{{ $drug->mannerofarrest ?? 'N/A' }}</div>
                                                            </div>

                                                            <br>
                                                            <!-- SECTION B -->
                                                            <div class="section-title mt-4">II. PERSON ARRESTED</div>

                                                            <div class="line-row">
                                                                <div class="line-label">Full Name:</div>
                                                                <div class="line-value">
                                                                    {{ $drug->firstname }} {{ $drug->middlename }} {{ $drug->lastname }}
                                                                </div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Gender:</div>
                                                                <div class="line-value">{{ $drug->gender }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Age:</div>
                                                                <div class="line-value">{{ $drug->age }} YEARS OLD</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Address:</div>
                                                                <div class="line-value">
                                                                    {{ $drug->province }}, {{ $drug->municipalitycity }}, {{ $drug->barangay }}
                                                                </div>
                                                            </div>

                                                            <br>
                                                            <!-- SECTION C -->
                                                            <div class="section-title mt-4">III. DETAILS OF ARREST</div>

                                                            <div class="line-row">
                                                                <div class="line-label">No. of Operations:</div>
                                                                <div class="line-value">{{ $drug->operationconducted }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Drug Quantity:</div>
                                                                <div class="line-value">{{ $drug->drugquantity }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Standard Drug Price:</div>
                                                                <div class="line-value">{{ $drug->drugprice }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Nature of Involvement:</div>
                                                                <div class="line-value">{{ $drug->natureofinvolvement }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Items Recovered / Facts:</div>
                                                                <div class="line-value">{{ $drug->itemrecovered }}</div>
                                                            </div>

                                                            <br>
                                                            <!-- SECTION D -->
                                                            <div class="section-title mt-4">IV. INVESTIGATING OFFICER</div>

                                                            <div class="line-row">
                                                                <div class="line-label">Police Investigator:</div>
                                                                <div class="line-value">{{ $drug->officer_firstname }} {{ $drug->officer_middlename }}. {{ $drug->officer_lastname }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Rank:</div>
                                                                <div class="line-value">{{ $drug->officer_rank }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Station:</div>
                                                                <div class="line-value">{{ $drug->station ?? 'MUNICIPALITY OF MANJUYOD' }}</div>
                                                            </div>

                                                            <div class="line-row">
                                                                <div class="line-label">Remarks:</div>
                                                                <div class="line-value">{{ $drug->remarks ?? 'N/A' }}</div>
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
                                    <div class="modal fade" id="editModal{{ $drug->id }}" tabindex="-1" aria-labelledby="requestModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-xl">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="requestModalLabel">Drug Case Information</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <form action="{{ route('admin.drugs.all.update', ['drug' => $drug->id]) }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')

                                                        <h5 class="mb-3">Apprehended Personal Information</h5>
                                                        <div class="row g-2 mb-3">
                                                            <div class="col-md-5">
                                                                <label class="form-label">First Name</label>
                                                                <input type="text" name="firstname" class="form-control" value="{{ $drug->firstname }}" required>
                                                            </div>
                                                            <div class="col-md-5">
                                                                <label class="form-label">Last Name</label>
                                                                <input type="text" name="lastname" class="form-control" value="{{ $drug->lastname }}" required>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <label class="form-label">M.I</label>
                                                                <input type="text" name="middlename" class="form-control" value="{{ $drug->middlename }}" required>
                                                            </div>
                                                        </div>

                                                        <div class="row g-2 mb-3">
                                                            <div class="col-md-5">
                                                                <label class="form-label">Gender</label>
                                                                <select class="form-select" name="gender" required>
                                                                    <option value="" disabled>Select Gender</option>
                                                                    <option value="Male" {{ $drug->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                                                    <option value="Female" {{ $drug->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                                                    <option value="Others" {{ $drug->gender == 'Others' ? 'selected' : '' }}>Others</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-5">
                                                                <label class="form-label">Marital Statu</label>
                                                                <select class="form-select" name="maritalstatus" required>
                                                                    <option value="" disabled>Select Marital Status</option>
                                                                    <option value="Single" {{ $drug->maritalstatus == 'Single' ? 'selected' : '' }}>Single</option>
                                                                    <option value="Married" {{ $drug->maritalstatus == 'Married' ? 'selected' : '' }}>Married</option>
                                                                    <option value="Divorced" {{ $drug->maritalstatus == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                                                                    <option value="Widowed" {{ $drug->maritalstatus == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                                                                    <option value="Separated" {{ $drug->maritalstatus == 'Separated' ? 'selected' : '' }}>Separated</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <label class="form-label">Age</label>
                                                                <input type="text" name="age" class="form-control" value="{{ $drug->age }}" required>
                                                            </div>
                                                        </div>
                                                        
                                                        <h6 class="mb-2">Permanent Address</h6>
                                                        <div class="row g-2 mb-3">
                                                            <div class="col-md-4">
                                                                <label class="form-label">Province</label>
                                                                <select class="form-select" name="province" required>
                                                                    <option value="" disabled>Select Province</option>
                                                                    <option value="Negros Oriental" {{ $drug->province == 'Negros Oriental' ? 'selected' : '' }}>Negros Oriental</option>
                                                                    <option value="Others" {{ $drug->province == 'Others' ? 'selected' : '' }}>Others</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Municipality/City</label>
                                                                <select class="form-select" name="municipalitycity" required>
                                                                    <option value="" disabled selected>Select Municipality/City</option>
                                                                    <option value="Bais" {{ $drug->municipalitycity == 'Bais' ? 'selected' : '' }}>Bais</option>
                                                                    <option value="Manjuyod" {{ $drug->municipalitycity == 'Manjuyod' ? 'selected' : '' }}>Manjuyod</option>
                                                                    <option value="Bindoy" {{ $drug->municipalitycity == 'Bindoy' ? 'selected' : '' }}>Bindoy</option>
                                                                    <option value="Other" {{ $drug->municipalitycity == 'Other' ? 'selected' : '' }}>Other</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Barangay</label>
                                                                <select class="form-select" name="barangay" required>
                                                                    <option value="" disabled selected>Select Barangay</option>
                                                                    <option value="Barangay 1"{{ $drug->barangay == 'Barangay 1' ? 'selected' : '' }}>Barangay 1</option>
                                                                    <option value="Barangay 2"{{ $drug->barangay == 'Barangay 2' ? 'selected' : '' }}>Barangay 2</option>
                                                                    <option value="Barangay 3"{{ $drug->barangay == 'Barangay 3' ? 'selected' : '' }}>Barangay 3</option>
                                                                    <option value="Barangay 4"{{ $drug->barangay == 'Barangay 4' ? 'selected' : '' }}>Barangay 4</option>
                                                                    <option value="Other"{{ $drug->barangay == 'Other' ? 'selected' : '' }}>Other</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <br>
                                                        <hr>
                                                        <h5 class="mb-3">Case Details</h5>
                                                        <div class="row g-2 mb-3">
                                                            <div class="col-md-8">
                                                                <label class="form-label">Drug Type</label>
                                                                <select class="form-select" name="drugtype" required>
                                                                    <option value="" disabled selected>Select Drug Type</option>
                                                                    <option value="Methamphetamine" {{ $drug->drugtype == 'Methamphetamine' ? 'selected' : '' }}>Methamphetamine</option>
                                                                    <option value="Marijuana" {{ $drug->drugtype == 'Marijuana' ? 'selected' : '' }}>Marijuana</option>
                                                                    <option value="Other" {{ $drug->drugtype == 'Other' ? 'selected' : '' }}>Other</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">No. of Operation Conducted</label>
                                                                <input type="text" name="operationconducted" class="form-control" value="{{ $drug->operationconducted }}">
                                                            </div>
                                                        </div>

                                                        <div class="row g-2 mb-3">
                                                            <div class="col-md-4">
                                                                <label class="form-label">Drug Quantity Recovered</label>
                                                                <input type="text" name="drugquantity" class="form-control" value="{{ $drug->drugquantity }}">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Standard Drug Price</label>
                                                                <input type="text" name="drugprice" class="form-control" value="{{ $drug->drugprice }}">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Nature of Involvement</label>
                                                                <select class="form-select" name="natureofinvolvement" required>
                                                                    <option value="" disabled selected>Select Type of Involvement</option>
                                                                    <option value="Buyer" {{ $drug->natureofinvolvement == 'Buyer' ? 'selected' : '' }} >Buyer</option>
                                                                    <option value="Seller" {{ $drug->natureofinvolvement == 'Seller' ? 'selected' : '' }}>Seller</option>
                                                                    <option value="User" {{ $drug->natureofinvolvement == 'User' ? 'selected' : '' }}>User</option>
                                                                    <option value="Other" {{ $drug->natureofinvolvement == 'Other' ? 'selected' : '' }}>Other</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="row g-2 mb-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label">Item Recovered / Facts</label>
                                                                <input type="text" name="itemrecovered" class="form-control" value="{{ $drug->itemrecovered }}">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">Case Status</label>
                                                                <select class="form-select" name="casestatus" required>
                                                                    <option value="" disabled selected>Select Case Status</option>
                                                                    <option value="Under Investigation" 
                                                                        {{ in_array($drug->casestatus, ['Under Investigation', 'Under Invetagation', 'Under Invetigation']) ? 'selected' : '' }}>
                                                                        Under Investigation
                                                                    </option>
                                                                    <option value="Filed in Court" {{ $drug->casestatus == 'Filed in Court' ? 'selected' : '' }}>Filed in Court</option>
                                                                    <option value="Closed" {{ $drug->casestatus == 'Closed' ? 'selected' : '' }}>Closed</option>
                                                                    <option value="Other" {{ $drug->casestatus == 'Other' ? 'selected' : '' }}>Other</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="row g-2 mb-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label">Place of Incident</label>
                                                                <select class="form-select" name="placeofincident" required>
                                                                    <option value="" disabled>Select Place of Incident</option>
                                                                    @foreach($barangays as $barangay)
                                                                        <option value="{{ $barangay->id }}" 
                                                                            {{ $drug->placeofincident == $barangay->id ? 'selected' : '' }}>
                                                                            {{ $barangay->barangay }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">Date of Apprehension</label>
                                                                <input type="date" name="dateofapprehension" class="form-control" value="{{ $drug->dateofapprehension }}">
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
                                                                            {{ $drug->policeofficer == $officer->id ? 'selected' : '' }}>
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
                                    <h5 class="modal-title" id="requestModalLabel">Drug Case Information</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <form id="multiStepForm" action="{{route('admin.drugs.all.store')}}" method="POST" enctype="multipart/form-data">
                                        @csrf

                                        <!-- STEP 1 -->
                                        <div class="form-step active">
                                            <h5 class="mb-3">Apprehended Personal Information</h5>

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
                                                        <option value="Baragnay 1">Baragnay 1</option>
                                                        <option value="Barangay 2">Barangay 2</option>
                                                        <option value="Barangay 3">Barangay 3</option>
                                                        <option value="Barangay 4">Barangay 4</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <button type="button" class="btn btn-primary mt-3 next-step float-end">Next</button>
                                        </div>

                                        <!-- STEP 2 -->
                                        <div class="form-step">
                                            <h5 class="mb-3">Case Details</h5>

                                            <div class="row g-2">
                                                <div class="col-md-8">
                                                    <label class="form-label">Drug Typle</label>
                                                    <select class="form-select" name="drugtype" required>
                                                        <option value="" disabled selected>Select Drug Type</option>
                                                        <option value="Methamphetamine">Methamphetamine</option>
                                                        <option value="Marijuana">Marijuana</option>
                                                        <option value="Separated">Other</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">No. of Operation Conducted</label>
                                                    <input type="text" name="operationconducted" class="form-control" placeholder="e.g 3">
                                                </div>
                                            </div>

                                            <div class="row g-2 mt-3">
                                                <div class="col-md-4">
                                                    <label class="form-label">Drug Quantity Recovered</label>
                                                    <input type="text" name="drugquantity" class="form-control" placeholder="e.g 12 grams" >
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Standard Drug Price</label>
                                                    <input type="text" name="drugprice" class="form-control" placeholder="e.g 1000" >
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Nature of Involvement</label>
                                                    <select class="form-select" name="natureofinvolvement" required>
                                                        <option value="" disabled selected>Select Type of Involvement</option>
                                                        <option value="Buyer">Buyer</option>
                                                        <option value="Seller">Seller</option>
                                                        <option value="User">User</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row g-2 mt-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Item Recovered / Facts</label>
                                                    <input type="text" name="itemrecovered" class="form-control" placeholder="e.g 2 sachets, marked money">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Case Status</label>
                                                    <select class="form-select" name="casestatus" required>
                                                        <option value="" disabled selected>Select Case Status</option>
                                                        <option value="Under Invetigation">Under Invetigation</option>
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