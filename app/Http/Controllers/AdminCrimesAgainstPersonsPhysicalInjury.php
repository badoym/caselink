<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use App\Models\Officer;
use App\Models\Barangay;

use App\Models\Rape;
use App\Models\Murder;
use App\Models\Homicide;
use App\Models\Injury;

class AdminCrimesAgainstPersonsPhysicalInjury extends Controller
{
    public function index(){

        $officers = Officer::where('status', 'Active')->get();
        $barangays = Barangay::all();

        $total_rape = Rape::count();
        $total_murder = Murder::count();
        $total_homicide = Homicide::count();
        $total_injury = Injury::count();

        $total_crimes_against_persons = $total_rape + $total_murder + $total_homicide + $total_injury;

        $injuries = DB::table('injuries')
            ->join('officers', 'injuries.policeofficer', '=', 'officers.id')
            ->join('barangays', 'injuries.placeofincident', '=', 'barangays.id')
            ->select(
                'injuries.*',
                'officers.firstname as officer_firstname',
                'officers.middlename as officer_middlename',
                'officers.lastname as officer_lastname',
                'officers.rank as officer_rank',
                'barangays.barangay as placeofincident_name'
            )
            ->orderBy('firstname', 'ASC')
            ->get();
        
        return view('admin.crimesagainstpersons.physicalinjury.index', compact(
                                                                    'officers', 
                                                                    'barangays',
                                                                    'injuries',
                                                                    'total_rape',
                                                                    'total_murder',
                                                                    'total_homicide',
                                                                    'total_injury',
                                                                    'total_crimes_against_persons'));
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

            'facts' => 'required|string',
            'casestatus' => 'required|string',
            'placeofincident' => 'required|string',
            'dateofapprehension' => 'required|string',

            'policeofficer' => 'required|string',
        ]);

        $data['crimecategory'] = 'Crimes Against Persons';
        $data['casetype'] = 'Physical Injury';

        Injury::create($data);

        return redirect(route('admin.crimesagainstpersons.physicalinjury.index'))->with('success', 'Case saved successfully');
    }

    public function update(Request $request, Injury $injury){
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

            'facts' => 'required|string',
            'casestatus' => 'required|string',
            'placeofincident' => 'required|string',
            'dateofapprehension' => 'required|string',

            'policeofficer' => 'required|string',
        ]);

        $injury->update($data);

        return redirect(route('admin.crimesagainstpersons.physicalinjury.index'))->with('success', 'Case updated successfully');
    }
}
