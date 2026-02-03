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

class AdminIllegalActivitiesIllegalLogging extends Controller
{
    public function index(){

        $loggings = DB::table('loggings')
            ->join('officers', 'loggings.policeofficer', '=', 'officers.id')
            ->join('barangays', 'loggings.placeofincident', '=', 'barangays.id')
            ->select(
                'loggings.*',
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

        return view('admin.illegalactivities.illegallogging.index', compact(
                                                                            'officers', 
                                                                            'barangays', 
                                                                            'loggings',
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

            'suspectfirstname' => 'required|string',
            'suspectlastname' => 'required|string',
            'suspectmiddlename' => 'required|string',
            'suspectage' => 'required|string',
            'suspectgender' => 'required|string',
            'suspectmaritalstatus' => 'required|string',
            'suspectprovince' => 'required|string',
            'suspectmunicipalitycity' => 'required|string',
            'suspectbarangay' => 'required|string',

            'itemconfiscated' => 'required|string',
            'facts' => 'required|string',
            'casestatus' => 'required|string',
            'placeofincident' => 'required|string',
            'dateofapprehension' => 'required|string',

            'policeofficer' => 'required|string',
        ]);

        $data['crimecategory'] = 'Illegal Activity';
        $data['casetype'] = 'Illegal Logging';

        Logging::create($data);

        return redirect(route('admin.illegalactivities.illegallogging.index'))->with('success', 'Case saved successfully');
    }

    public function update(Request $request, Logging $logging){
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

            'itemconfiscated' => 'required|string',
            'facts' => 'required|string',
            'casestatus' => 'required|string',
            'placeofincident' => 'required|string',
            'dateofapprehension' => 'required|string',

            'policeofficer' => 'required|string',
        ]);

        $logging->update($data);

        return redirect(route('admin.illegalactivities.illegallogging.index'))->with('success', 'Case updated successfully');
    }
}

