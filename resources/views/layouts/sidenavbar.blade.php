<div id="sidebar">
    <button id="toggleSidebar">
        <i id="toggleIcon" class="fa-solid fa-eye-slash"></i>
    </button>
</div>
               
<img src="{{ asset('images/PNP.png') }} " alt="LCC Logo" width="90" height="100" class="mt-3 mb-2 mx-auto d-block">
<h4 class="text-center mt-1 mb-0">PNP</h4>
<h6 class="text-center">Philippine National Police</h6>
<br>
                
<a href="{{route('admin.dashboard.index')}}" class="{{ request()->routeIs('admin.dashboard.index') ? 'active' : '' }}">Dashboard</a>

<span class="nav-header">Master Data</span>
<a href="{{route('admin.policeofficer.index')}}" class="{{ request()->routeIs('admin.policeofficer.index') ? 'active' : '' }}">Pollice Officer</a>
<a href="{{route('admin.barangay.index')}}" class="{{ request()->routeIs('admin.barangay.index') ? 'active' : '' }}">Barangay</a> 

<span class="nav-header">Crime Module</span>
<a href="{{route('admin.drugs.methamphetamine.index')}}" 
    class="{{ request()->routeIs([
        'admin.drugs.methamphetamine.index',
        'admin.drugs.marijuana.index'
        ]) ? 'active' : '' }}">

    Illegal Drugs
</a>
<a href="{{route('admin.illegalactivities.gambling.index')}}"
    class="{{ request()->routeIs([
        'admin.illegalactivities.gambling.index',
        'admin.illegalactivities.loosefirearms.index',
        'admin.illegalactivities.illegallogging.index',
        'admin.illegalactivities.illegalfishing.index'
        ]) ? 'active' : '' }}">

    Illegal Activities
</a>
<a href="{{route('admin.propertycrimes.theft.index')}}"
    class="{{ request()->routeIs([
        'admin.propertycrimes.theft.index',
        'admin.propertycrimes.robbery.index',
        'admin.propertycrimes.carnapping.index'
        ]) ? 'active' : '' }}">

    Property Crimes
</a>
<!--
<a href="{{route('admin.vehiclecrimes.carnapping.index')}}"    
    class="{{ request()->routeIs([
        'admin.vehiclecrimes.carnapping.index',
        'admin.vehiclecrimes.carnapping.index',
        'admin.vehiclecrimes.motorcycle.index'
        ]) ? 'active' : '' }}">

    Vehicle Crimes
</a>
-->
<a href="{{route('admin.crimesagainstpersons.rape.index')}}"    
    class="{{ request()->routeIs([
        'admin.crimesagainstpersons.rape.index',
        'admin.crimesagainstpersons.murder.index',
        'admin.crimesagainstpersons.homecide.index',
        'admin.crimesagainstpersons.physicalinjury.index',
        ]) ? 'active' : '' }}">

    Crimes Against Persons
</a>

<a href="{{route('admin.warrants.wantedperson.index')}}"    
    class="{{ request()->routeIs([
        'admin.warrants.wantedperson.index',
        'admin.warrants.mostwantedperson.index',
        ]) ? 'active' : '' }}">

    Warrants
</a>

<!-- 
<span class="nav-header">Case Management</span>
<a href="">Case Status</a>
<a href="">Evidence Records</a>
-->

<span class="nav-header">Reports</span>
<a href="{{route('admin.admin.report.index')}}"    
    class="{{ request()->routeIs([
        'admin.admin.report.index',
        ]) ? 'active' : '' }}">

    Generate Report
</a>