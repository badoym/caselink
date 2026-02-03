<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Barangay;

class AdminBarangayController extends Controller
{
    public function index(){

        $total_barangays = Barangay::count();
        $barangays = Barangay::withCount([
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

        $chartLabels = [];
        $chartData = [];

        foreach ($barangays as $barangay) {
            $chartLabels[] = $barangay->barangay;

            $chartData[] =
                $barangay->marijuanas_count +
                $barangay->methamphetamines_count +
                $barangay->gamblings_count +
                $barangay->firearms_count +
                $barangay->loggings_count +
                $barangay->fishings_count +
                $barangay->thefts_count +
                $barangay->robberies_count +
                $barangay->carnaps_count +
                $barangay->motorcycles_count +
                $barangay->rapes_count +
                $barangay->murders_count +
                $barangay->homicides_count +
                $barangay->injuries_count +
                $barangay->wanted_people_count +
                $barangay->most_wanted_people_count;
        }

        return view('admin.barangay.index', compact(
                                                    'barangays', 
                                                    'chartLabels',
                                                    'chartData',
                                                    'total_barangays'));
    }

    public function store(Request $request){
        $data = $request->validate([
            'barangay' => 'required|string',
            'contactnumber' => 'required|string',
            'emailaddress' => 'required|string',
            'barangaycaptain' => 'required|string',
            'contactnocaptain' => 'required|string',
        ]);

        Barangay::create($data);

        return redirect(route('admin.barangay.index'))->with('success', 'Barangay has been successfully saved');
    }

    public function update(Request $request, Barangay $barangay){
        $data = $request->validate([
            'barangay' => 'required|string',
            'contactnumber' => 'required|string',
            'emailaddress' => 'required|string',
            'barangaycaptain' => 'required|string',
            'contactnocaptain' => 'required|string',
        ]);

        $barangay->update($data);

        return redirect(route('admin.barangay.index'))->with('success', 'Barangay has been successfully updated');
    }
}
