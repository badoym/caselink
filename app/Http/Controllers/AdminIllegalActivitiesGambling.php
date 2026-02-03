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

class AdminIllegalActivitiesGambling extends Controller
{
    public function index(){

        $gamblings = DB::table('gamblings')
            ->join('officers', 'gamblings.policeofficer', '=', 'officers.id')
            ->join('barangays', 'gamblings.placeofincident', '=', 'barangays.id')
            ->select(
                'gamblings.*',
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

        return view('admin.illegalactivities.gambling.index', compact(
                                                                    'gamblings', 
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
            'itemrecovered' => 'required|string',
            'facts' => 'required|string',
            'casestatus' => 'required|string',
            'placeofincident' => 'required|string',
            'dateofapprehension' => 'required|string',

            'policeofficer' => 'required|string',
        ]);

        $data['crimecategory'] = 'Illegal Activity';
        $data['casetype'] = 'Gambling';

        Gambling::create($data);

        return redirect(route('admin.illegalactivities.gambling.index'))->with('success', 'Case saved successfully');
    }

    public function update(Request $request, Gambling $gambling){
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
            'itemrecovered' => 'required|string',
            'facts' => 'required|string',
            'casestatus' => 'required|string',
            'placeofincident' => 'required|string',
            'dateofapprehension' => 'required|string',

            'policeofficer' => 'required|string',
        ]);

        $gambling->update($data);

        return redirect(route('admin.illegalactivities.gambling.index'))->with('success', 'Case updated successfully');
    }
}
