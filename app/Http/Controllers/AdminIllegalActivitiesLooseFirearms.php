<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Officer;
use App\Models\Barangay;

use App\Models\Gambling;
use App\Models\Firearm;
use App\Models\Logging;
use App\Models\Fishing;

use Illuminate\Support\Facades\DB;

class AdminIllegalActivitiesLooseFirearms extends Controller
{
    public function index(){

        $firearms = DB::table('firearms')
            ->join('officers', 'firearms.policeofficer', '=', 'officers.id')
            ->join('barangays', 'firearms.placeofincident', '=', 'barangays.id')
            ->select(
                'firearms.*',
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

        $total_gambling = Gambling::count();
        $total_firearms = Firearm::count();
        $total_loggings = Logging::count();
        $total_fishings = Fishing::count();

        $total_illegal_activities = $total_gambling + $total_firearms + $total_loggings + $total_fishings;
        
        return view('admin.illegalactivities.loosefirearms.index', compact(
                                                                            'firearms',
                                                                            'officers',
                                                                            'barangays',
                                                                            'total_gambling',
                                                                            'total_firearms',
                                                                            'total_loggings',
                                                                            'total_fishings',
                                                                            'total_illegal_activities'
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

            'operationconducted' => 'required|string',
            'firearmsrecovered' => 'required|string',
            'firearmssurrendered' => 'required|string',
            'facts' => 'required|string',
            'casestatus' => 'required|string',
            'placeofincident' => 'required|string',
            'dateofapprehension' => 'required|string',

            'policeofficer' => 'required|string',
        ]);

        $data['crimecategory'] = 'Illegal Activity';
        $data['casetype'] = 'Illegal Firearms';

        Firearm::create($data);

        return redirect(route('admin.illegalactivities.loosefirearms.index'))->with('success', 'Case saved successfully');

    }

    public function update(Request $request, Firearm $losefirearms){
        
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
            'firearmsrecovered' => 'required|string',
            'firearmssurrendered' => 'required|string',
            'facts' => 'required|string',
            'casestatus' => 'required|string',
            'placeofincident' => 'required|string',
            'dateofapprehension' => 'required|string',

            'policeofficer' => 'required|string',
        ]);

        $losefirearms->update($data);

        return redirect(route('admin.illegalactivities.loosefirearms.index'))->with('success', 'Case updated successfully');

    }
}
