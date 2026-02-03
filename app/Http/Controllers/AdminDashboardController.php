<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barangay;
use App\Models\Officer;

use App\Models\Marijuana;
use App\Models\Methamphetamine;

use App\Models\Gambling;
use App\Models\Firearm;
use App\Models\Logging;
use App\Models\Fishing;

use App\Models\Theft;
use App\Models\Robbery;

use App\Models\Carnap;
use App\Models\Motorcycle;

use App\Models\Rape;
use App\Models\Murder;
use App\Models\Homicide;
use App\Models\Injury;

use App\Models\WantedPerson;
use App\Models\MostWantedPerson;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class AdminDashboardController extends Controller
{
    public function index(Request $request){

        $total_barangay = Barangay::count();
        $total_officer = Officer::count();

        //Illegal Drugs
        $total_marijuana = Marijuana::count();
        $total_methamphetamine = Methamphetamine::count();
        $total_illegal_drugs = $total_marijuana + $total_methamphetamine;

        //Illegal Activities
        $total_gambling = Gambling::count();
        $total_firearms = Firearm::count();
        $total_logging = Logging::count();
        $total_fishing = Fishing::count();
        $total_illegal_activities = $total_gambling  + $total_firearms + $total_logging + $total_fishing;

        //Illegal Activities
        $total_theft = Theft::count();
        $total_robbery = Robbery::count();
        $total_property_crimes =  $total_theft + $total_robbery;

        //Vehicle Crimes
        $total_carnaping = Carnap::count();
        $total_motrocycle = Motorcycle::count();
        $total_vehicle_crimes =  $total_carnaping + $total_motrocycle;

        //Crime Against Person
        $total_rape = Rape::count();
        $total_murder = Murder::count();
        $total_homicide = Homicide::count();
        $total_injury = Injury::count();
        $total_crime_againts_person = $total_rape  + $total_murder + $total_homicide + $total_injury;

        //Warrants
        $total_wanted_person = WantedPerson::count();
        $total_most_wanted_person = MostWantedPerson::count();
        $total_warrants =  $total_wanted_person + $total_most_wanted_person;

        $total_crime = $total_illegal_drugs +  $total_illegal_activities + $total_property_crimes + $total_vehicle_crimes + $total_crime_againts_person + $total_warrants;


        

        $today = Carbon::now()->format('Y-m-d');
        //Illegal Drugs
        $totalmarijuana = Marijuana::whereDate('created_at', $today)->count();
        $totalmethamphetamine = Methamphetamine::whereDate('created_at', $today)->count();
        $totalillegaldrugs = $totalmarijuana + $totalmethamphetamine;

        //Illegal Activities
        $totalgambling = Gambling::whereDate('created_at', $today)->count();
        $totalfirearms = Firearm::whereDate('created_at', $today)->count();
        $totallogging = Logging::whereDate('created_at', $today)->count();
        $totalfishing = Fishing::whereDate('created_at', $today)->count();
        $totalillegalactivities = $totalgambling  + $totalfirearms + $totallogging + $totalfishing;

        //Illegal Activities
        $totaltheft = Theft::whereDate('created_at', $today)->count();
        $totalrobbery = Robbery::whereDate('created_at', $today)->count();
        $totalpropertycrimes =  $totaltheft + $totalrobbery;

        //Vehicle Crimes
        $totalcarnaping = Carnap::whereDate('created_at', $today)->count();
        $totalmotrocycle = Motorcycle::whereDate('created_at', $today)->count();
        $totalvehiclecrimes =  $totalcarnaping + $totalmotrocycle;

        //Crime Against Person
        $totalrape = Rape::whereDate('created_at', $today)->count();
        $totalmurder = Murder::whereDate('created_at', $today)->count();
        $totalhomicide = Homicide::whereDate('created_at', $today)->count();
        $totalinjury = Injury::whereDate('created_at', $today)->count();
        $totalcrimeagaintsperson = $totalrape  + $totalmurder + $totalhomicide + $totalinjury;

        //Warrants
        $totalwantedperson = WantedPerson::whereDate('created_at', $today)->count();
        $totalmostwantedperson = MostWantedPerson::whereDate('created_at', $today)->count();
        $totalwarrants =  $totalwantedperson + $totalmostwantedperson;

        $todaytransaction = $totalillegaldrugs +  $totalillegalactivities + $totalpropertycrimes + $totalvehiclecrimes + $totalcrimeagaintsperson + $totalwarrants;


        $selectedYear = $request->get('year', now()->year);

        $currentYear  = $selectedYear;
        $previousYear = $selectedYear - 1;

        $countByYear = function ($model, $year) {
            return $model::whereYear('dateofapprehension', $year)->count();
        };

        $currentYearData = [
            $countByYear(Methamphetamine::class, $currentYear),
            $countByYear(Marijuana::class, $currentYear),
            $countByYear(Gambling::class, $currentYear),
            $countByYear(Firearm::class, $currentYear),
            $countByYear(Logging::class, $currentYear),
            $countByYear(Fishing::class, $currentYear),
            $countByYear(Theft::class, $currentYear),
            $countByYear(Robbery::class, $currentYear),
            $countByYear(Carnap::class, $currentYear),
            $countByYear(Rape::class, $currentYear),
            $countByYear(Murder::class, $currentYear),
            $countByYear(Homicide::class, $currentYear),
            $countByYear(Injury::class, $currentYear),
            $countByYear(WantedPerson::class, $currentYear),
            $countByYear(MostWantedPerson::class, $currentYear),
        ];

        $previousYearData = [
            $countByYear(Methamphetamine::class, $previousYear),
            $countByYear(Marijuana::class, $previousYear),
            $countByYear(Gambling::class, $previousYear),
            $countByYear(Firearm::class, $previousYear),
            $countByYear(Logging::class, $previousYear),
            $countByYear(Fishing::class, $previousYear),
            $countByYear(Theft::class, $previousYear),
            $countByYear(Robbery::class, $previousYear),
            $countByYear(Carnap::class, $previousYear),
            $countByYear(Rape::class, $previousYear),
            $countByYear(Murder::class, $previousYear),
            $countByYear(Homicide::class, $previousYear),
            $countByYear(Injury::class, $previousYear),
            $countByYear(WantedPerson::class, $previousYear),
            $countByYear(MostWantedPerson::class, $previousYear),
        ];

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


        $underInvestigation = 0;
        $filedInCourt = 0;
        $closedCases = 0;

        $models = [
            Marijuana::class,
            Methamphetamine::class,
            Gambling::class,
            Firearm::class,
            Logging::class,
            Fishing::class,
            Theft::class,
            Robbery::class,
            Carnap::class,
            Motorcycle::class,
            Rape::class,
            Murder::class,
            Homicide::class,
            Injury::class,
            WantedPerson::class,
            MostWantedPerson::class,
        ];

        foreach ($models as $model) {
            $underInvestigation += $model::where('casestatus', 'Under Investigation')->count();
            $filedInCourt       += $model::where('casestatus', 'Filed in Court')->count();
            $closedCases        += $model::where('casestatus', 'Closed')->count();
        }



        return view('admin.dashboard.index', compact(
                                                    'currentYear',
                                                    'previousYear',
                                                    'selectedYear',
                                                    'currentYearData',
                                                    'previousYearData',
                                                    'total_barangay', 
                                                    'total_officer',
                                                    'total_illegal_drugs',
                                                    'total_illegal_activities',
                                                    'total_property_crimes',
                                                    'total_vehicle_crimes',
                                                    'total_crime_againts_person',
                                                    'total_warrants',
                                                    'total_crime',
                                                    'todaytransaction',


                                                    'barangays', 
                                                    'chartLabels',
                                                    'chartData',
                                                    'total_barangays',

                                                    'underInvestigation',
                                                    'filedInCourt',
                                                    'closedCases',
                                                ));
    }
}
