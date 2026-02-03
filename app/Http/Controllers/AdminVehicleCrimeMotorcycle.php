<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Officer;
use App\Models\Barangay;

use App\Models\Carnap;
use App\Models\Motorcycle;

use Illuminate\Support\Facades\DB;

class AdminVehicleCrimeMotorcycle extends Controller
{
    public function index(){

        $motorcycles = DB::table('motorcycles')
            ->join('officers', 'motorcycles.policeofficer', '=', 'officers.id')
            ->join('barangays', 'motorcycles.placeofincident', '=', 'barangays.id')
            ->select(
                'motorcycles.*',
                'officers.firstname as officer_firstname',
                'officers.middlename as officer_middlename',
                'officers.lastname as officer_lastname',
                'officers.rank as officer_rank',
                'barangays.barangay as placeofincident_name'
            )
            ->orderBy('firstname', 'ASC')
            ->get();

        $officers = Officer::where('status', 'Active')->get();
        $barangays = Barangay::all();

        $total_carnaping = Carnap::count();
        $total_motorcycle = Motorcycle::count();

        $total_vehicle_crimes = $total_carnaping + $total_motorcycle;

        return view('admin.vehiclecrimes.motorcycle.index', compact(
                                                                'officers', 
                                                                'barangays',
                                                                'motorcycles',
                                                                'total_carnaping',
                                                                'total_motorcycle',
                                                                'total_vehicle_crimes'
                                                            ));
    }

    public function store(Request $request){
        $data = $request->validate([

            'firstname' => 'required|string',
            'lastname' => 'required|string',
            'middlename' => 'required|string',
            'age' => 'required|string',
            'gender' => 'required|string',
            'maritalstatus' => 'required|string',
            'province' => 'required|string',
            'municipalitycity' => 'required|string',
            'barangay' => 'required|string',

            'suspectfirstname' => 'required|string',
            'suspectlastname' => 'required|string',
            'suspectmiddlename' => 'required|string',
            'suspectage' => 'required|string',
            'suspectgender' => 'required|string',
            'suspectmaritalstatus' => 'required|string',
            'suspectprovince' => 'required|string',
            'suspectmunicipalitycity' => 'required|string',
            'suspectbarangay' => 'required|string',

            'brandmodel' => 'required|string',
            'color' => 'required|string',
            'plateno' => 'required|string',
            'itemrecovered' => 'required|string',
            'facts' => 'required|string',
            'casestatus' => 'required|string',
            'placeofincident' => 'required|string',
            'dateofapprehension' => 'required|string',

            'policeofficer' => 'required|string',
        ]);

        $data['crimecategory'] = 'Vehicle Crimes';
        $data['casetype'] = 'Motorcycle';


        Motorcycle::create($data);

        return redirect(route('admin.vehiclecrimes.motorcycle.index'))->with('success', 'Case has been successfully saved');
    }

    public function update(Request $request, Motorcycle $motorcycle){
        $data = $request->validate([

            'firstname' => 'required|string',
            'lastname' => 'required|string',
            'middlename' => 'required|string',
            'age' => 'required|string',
            'gender' => 'required|string',
            'maritalstatus' => 'required|string',
            'province' => 'required|string',
            'municipalitycity' => 'required|string',
            'barangay' => 'required|string',

            'suspectfirstname' => 'required|string',
            'suspectlastname' => 'required|string',
            'suspectmiddlename' => 'required|string',
            'suspectage' => 'required|string',
            'suspectgender' => 'required|string',
            'suspectmaritalstatus' => 'required|string',
            'suspectprovince' => 'required|string',
            'suspectmunicipalitycity' => 'required|string',
            'suspectbarangay' => 'required|string',

            'brandmodel' => 'required|string',
            'color' => 'required|string',
            'plateno' => 'required|string',
            'itemrecovered' => 'required|string',
            'facts' => 'required|string',
            'casestatus' => 'required|string',
            'placeofincident' => 'required|string',
            'dateofapprehension' => 'required|string',

            'policeofficer' => 'required|string',
        ]);

        $motorcycle->update($data);

        return redirect(route('admin.vehiclecrimes.motorcycle.index'))->with('success', 'Case has been successfully updated');
    }
}
