<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Officer;
use App\Models\Barangay;

use App\Models\Theft;
use App\Models\Robbery;
use App\Models\Carnap;

use Illuminate\Support\Facades\DB;

class AdminPropertyCrimeTheft extends Controller
{
    public function index(){

        $thefts = DB::table('thefts')
            ->join('officers', 'thefts.policeofficer', '=', 'officers.id')
            ->join('barangays', 'thefts.placeofincident', '=', 'barangays.id')
            ->select(
                'thefts.*',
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

        $total_property_crime = $total_theft + $total_robbery + $total_carnap ;

        return view('admin.propertycrimes.theft.index', compact(
                                                                'officers', 
                                                                'barangays',
                                                                'thefts',
                                                                'total_theft',
                                                                'total_robbery',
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
        $data['casetype'] = 'Theft';

        Theft::create($data);

        return redirect(route('admin.propertycrimes.theft.index'))->with('success', 'Case saved successfully');
    }

    public function update(Request $request, Theft $theft){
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

        $theft->update($data);

        return redirect(route('admin.propertycrimes.theft.index'))->with('success', 'Case updated successfully');
    }
}
