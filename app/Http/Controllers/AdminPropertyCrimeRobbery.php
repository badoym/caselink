<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Officer;
use App\Models\Barangay;

use App\Models\Theft;
use App\Models\Robbery;
use App\Models\Carnap;

use Illuminate\Support\Facades\DB;

class AdminPropertyCrimeRobbery extends Controller
{
    public function index(){

        $robberies = DB::table('robberies')
            ->join('officers', 'robberies.policeofficer', '=', 'officers.id')
            ->join('barangays', 'robberies.placeofincident', '=', 'barangays.id')
            ->select(
                'robberies.*',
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

        $total_theft = Theft::count();
        $total_robbery = Robbery::count();
        $total_carnap = Carnap::count();

        $total_property_crime = $total_theft + $total_robbery + $total_carnap;

        return view('admin.propertycrimes.robbery.index', compact(
                                                                'officers', 
                                                                'barangays',
                                                                'robberies',
                                                                'total_robbery',
                                                                'total_theft',
                                                                'total_carnap',
                                                                'total_property_crime'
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

            'itemrecovered' => 'required|string',
            'facts' => 'required|string',
            'casestatus' => 'required|string',
            'placeofincident' => 'required|string',
            'dateofapprehension' => 'required|string',

            'policeofficer' => 'required|string',
        ]);

        $data['crimecategory'] = 'Property Crimes';
        $data['casetype'] = 'Robbery';

        Robbery::create($data);

        return redirect(route('admin.propertycrimes.robbery.index'))->with('success', 'Case saved successfully');
    }

    public function update(Request $request, Robbery $robbery){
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

            'itemrecovered' => 'required|string',
            'facts' => 'required|string',
            'casestatus' => 'required|string',
            'placeofincident' => 'required|string',
            'dateofapprehension' => 'required|string',

            'policeofficer' => 'required|string',
        ]);

        $robbery->update($data);

        return redirect(route('admin.propertycrimes.robbery.index'))->with('success', 'Case updated successfully');
    }
}
