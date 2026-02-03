<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Officer;
use App\Models\Barangay;
use App\Models\Methamphetamine;
use App\Models\Marijuana;
use Illuminate\Support\Facades\DB;

class AdminDrugsMethamphetamine extends Controller
{
public function index(){
        
    $drugs = DB::table('methamphetamines')
        ->join('officers', 'methamphetamines.policeofficer', '=', 'officers.id')
        ->join('barangays', 'methamphetamines.placeofincident', '=', 'barangays.id')
        ->select(
            'methamphetamines.*',
            'officers.firstname as officer_firstname',
            'officers.middlename as officer_middlename',
            'officers.lastname as officer_lastname',
            'officers.rank as officer_rank',
            'barangays.barangay as placeofincident_name'
        )
        ->orderBy('firstname', 'ASC')
        ->get();

        $total_methamphetamin = Methamphetamine::count();
        $total_marijuana = Marijuana::count();

        $total_illegal_drugs_cases = $total_methamphetamin + $total_marijuana;

        $officers = Officer::where('status', 'Active')->get();
        $barangays = Barangay::all();

        return view('admin.drugs.methamphetamine.index', compact(
                                                'officers', 
                                                'barangays', 
                                                'drugs', 
                                                'total_illegal_drugs_cases', 
                                                'total_methamphetamin',
                                                'total_marijuana'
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
            'drugquantity' => 'required|string',
            'drugprice' => 'required|string',
            'natureofinvolvement' => 'required|string',
            'itemrecovered' => 'required|string',
            'casestatus' => 'required|string',
            'placeofincident' => 'required|string',
            'dateofapprehension' => 'required|string',

            'policeofficer' => 'required|string',
        ]);

        $data['drugtype'] = 'Methamphetamine';
        $data['crimecategory'] = 'Illegal Drugs';
        
        Methamphetamine::create($data);

        return redirect(route('admin.drugs.methamphetamine.index'))->with('success', 'Case saved successfully');
    }

    public function update(Request $request, Methamphetamine $drug){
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
            'drugquantity' => 'required|string',
            'drugprice' => 'required|string',
            'natureofinvolvement' => 'required|string',
            'itemrecovered' => 'required|string',
            'casestatus' => 'required|string',
            'placeofincident' => 'required|string',
            'dateofapprehension' => 'required|string',

            'policeofficer' => 'required|string',
        ]);

        $drug->update($data);

        return redirect(route('admin.drugs.methamphetamine.index'))->with('success', 'Case updated successfully');
    }
}
