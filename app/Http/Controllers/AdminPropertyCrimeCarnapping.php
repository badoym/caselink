<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\Officer;
use App\Models\Barangay;

use App\Models\Theft;
use App\Models\Robbery;
use App\Models\Carnap;

use Illuminate\Support\Facades\DB;

class AdminPropertyCrimeCarnapping extends Controller
{
    public function index(){

        $carnaps = DB::table('carnaps')
            ->join('officers', 'carnaps.policeofficer', '=', 'officers.id')
            ->join('barangays', 'carnaps.placeofincident', '=', 'barangays.id')
            ->select(
                'carnaps.*',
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

        return view('admin.propertycrimes.carnapping.index', compact(
                                                                'officers', 
                                                                'barangays',
                                                                'carnaps',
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
        $data['casetype'] = 'Carnapping';


        Carnap::create($data);

        return redirect(route('admin.propertycrimes.carnapping.index'))->with('success', 'Case saved successfully');
    }

    public function update(Request $request, Carnap $carnap){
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

        $carnap->update($data);

        return redirect(route('admin.propertycrimes.carnapping.index'))->with('success', 'Case updated successfully');
    }
}
