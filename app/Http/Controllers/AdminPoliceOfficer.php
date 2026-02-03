<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Officer;

class AdminPoliceOfficer extends Controller
{
    public function index(){

        $total_officers = Officer::count();
        $total_active_officers = Officer::where('status', 'active')->count();
        $total_reassigned_officers = Officer::where('status', 'reassigned')->count();
        $total_retired_officers = Officer::where('status', 'retired')->count();
        $officers = Officer::withCount([
            'marijuanas',
            'methamphetamines',
            'gamblings',
            'firearms',
            'loggings',
            'fishings',
            'thefts',
            'robberies',
            'carnaps',
            'motorcycles',
            'rapes',
            'murders',
            'homicides',
            'injuries',
            'wanted_people',
            'most_wanted_people'
        ])->get();

        return view('admin.policeofficer.index', compact('officers', 'total_officers', 'total_active_officers', 'total_retired_officers', 'total_reassigned_officers'));
    }

    public function store(Request $request){
        $data = $request->validate([
            'firstname' => 'required|string',
            'lastname' => 'required|string',
            'middlename' => 'required|string',
            'suffix' => 'nullable|string',
            'gender' => 'required|string',
            'dateofbirth' => 'required|string',
            'contactnumber' => 'required|string',
            'emailaddress' => 'required|string',
            'status' => 'required|string',

            'idnumber' => 'required|string',
            'rank' => 'required|string',

            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'emergencycontactperson' => 'required|string',
            'emergencycontactnumber' => 'required|string',
        ]);

        $data['suffix'] = $data['suffix'] ?? '';

        // Save the uploaded image
        if ($request->hasFile('image')) {
            $filename = time().'_'.$request->image->getClientOriginalName();
            $path = $request->image->storeAs('applications', $filename, 'public');
            $data['image'] = $path;
        }else {
            $data['image'] = ''; // or null kung nullable ang DB column
        }

        Officer::create($data);

        return redirect(route('admin.policeofficer.index'))->with('success', 'Officer has been successfully saved');
    }

    public function update(Request $request, Officer $officer){

        $data = $request->validate([
            'firstname' => 'required|string',
            'lastname' => 'required|string',
            'middlename' => 'required|string',
            'suffix' => 'nullable|string',
            'gender' => 'required|string',
            'dateofbirth' => 'required|string',
            'contactnumber' => 'required|string',
            'emailaddress' => 'required|string',
            'status' => 'required|string',

            'idnumber' => 'required|string',
            'rank' => 'required|string',

            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'emergencycontactperson' => 'required|string',
            'emergencycontactnumber' => 'required|string',
        ]);

        $data['suffix'] = $data['suffix'] ?? '';

        // Save the uploaded image
        if ($request->hasFile('image')) {
            $filename = time().'_'.$request->image->getClientOriginalName();
            $path = $request->image->storeAs('applications', $filename, 'public');
            $data['image'] = $path;
        }
        else {
            $data['image'] = ''; // or null kung nullable ang DB column
        }

        $officer->update($data);

        return redirect(route('admin.policeofficer.index'))->with('success', 'Officer info has been successfully updated');
    }
}
