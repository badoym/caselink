<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Officer;
use App\Models\Barangay;

use App\Models\WantedPerson;
use App\Models\MostWantedPerson;

use Illuminate\Support\Facades\DB;

class AdminWarrantsMostWantedPerson extends Controller
{
    public function index(){

        $mostwantedpeople = DB::table('most_wanted_people')
            ->join('officers', 'most_wanted_people.policeofficer', '=', 'officers.id')
            ->join('barangays', 'most_wanted_people.placeofincident', '=', 'barangays.id')
            ->select(
                'most_wanted_people.*',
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

        $total_wanted_person = WantedPerson::count();
        $total_most_wanted_person = MostWantedPerson::count();

        $total_wanted_and_most_Wanted_person = $total_wanted_person + $total_most_wanted_person;


        return view('admin.warrants.mostwantedperson.index', compact(
                                                                    'officers', 
                                                                    'barangays', 
                                                                    'total_wanted_person',
                                                                    'total_most_wanted_person',
                                                                    'total_wanted_and_most_Wanted_person',
                                                                    'mostwantedpeople'));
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

            'operationconducted' => 'required|string',
            'facts' => 'required|string',
            'casestatus' => 'required|string',
            'placeofincident' => 'required|string',
            'dateofapprehension' => 'required|string',

            'policeofficer' => 'required|string',
        ]);

        $data['crimecategory'] = 'Warrants';
        $data['casetype'] = 'Most Wanted Person';

        MostWantedPerson::create($data);

        return redirect(route('admin.warrants.mostwantedperson.index'))->with('success', 'Case saved successfully');
    }

    public function update(Request $request, MostWantedPerson $most_wanted_people){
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

            'operationconducted' => 'required|string',
            'facts' => 'required|string',
            'casestatus' => 'required|string',
            'placeofincident' => 'required|string',
            'dateofapprehension' => 'required|string',

            'policeofficer' => 'required|string',
        ]);

        $most_wanted_people->update($data);

        return redirect(route('admin.warrants.mostwantedperson.index'))->with('success', 'Case updated successfully');
    }
}
