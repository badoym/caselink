<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

// MODELS
use App\Models\Methamphetamine;
use App\Models\Marijuana;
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

// PDF
use Barryvdh\DomPDF\Facade\Pdf;

class AdminGenerateReport extends Controller
{
    /* =========================
        MAIN PAGE
    ==========================*/
    public function index()
    {
        return view('admin.generatereport.index');
    }

    /* =========================
        AJAX DATA
    ==========================*/
    public function ajaxData(Request $request)
    {
        $from = $request->from_date;
        $to   = $request->to_date;
        $case = $request->case_type;

        $models = [
            'Methamphetamine'   => Methamphetamine::class,
            'Marijuana'         => Marijuana::class,
            'Gambling'          => Gambling::class,
            'Firearm'           => Firearm::class,
            'Logging'           => Logging::class,
            'Fishing'           => Fishing::class,
            'Theft'             => Theft::class,
            'Robbery'           => Robbery::class,
            'Carnap'            => Carnap::class,
            'Rape'              => Rape::class,
            'Murder'            => Murder::class,
            'Homicide'          => Homicide::class,
            'Injury'            => Injury::class,
            'WantedPerson'      => WantedPerson::class,
            'MostWantedPerson'  => MostWantedPerson::class,
        ];

        // Illegal Drugs
        $total_illegal_drugs =
            Methamphetamine::whereBetween('dateofapprehension', [$from, $to])->count()
            + Marijuana::whereBetween('dateofapprehension', [$from, $to])->count();

        // Illegal Activities
        $total_illegal_activities =
            Gambling::whereBetween('dateofapprehension', [$from, $to])->count()
            + Firearm::whereBetween('dateofapprehension', [$from, $to])->count()
            + Logging::whereBetween('dateofapprehension', [$from, $to])->count()
            + Fishing::whereBetween('dateofapprehension', [$from, $to])->count();

        // Property Crimes
        $total_property_crimes =
            Theft::whereBetween('dateofapprehension', [$from, $to])->count()
            + Robbery::whereBetween('dateofapprehension', [$from, $to])->count();

        // Vehicle Crimes
        $total_vehicle_crimes =
            Carnap::whereBetween('dateofapprehension', [$from, $to])->count()
            + Motorcycle::whereBetween('dateofapprehension', [$from, $to])->count();

        // Crimes Against Person
        $total_crime_againts_person =
            Rape::whereBetween('dateofapprehension', [$from, $to])->count()
            + Murder::whereBetween('dateofapprehension', [$from, $to])->count()
            + Homicide::whereBetween('dateofapprehension', [$from, $to])->count()
            + Injury::whereBetween('dateofapprehension', [$from, $to])->count();

        // Warrants
        $total_warrants =
            WantedPerson::whereBetween('dateofapprehension', [$from, $to])->count()
            + MostWantedPerson::whereBetween('dateofapprehension', [$from, $to])->count();


        /* ===== CHART DATA (ALL CASES, DATE FILTERED) ===== */
        $chartData = [];
        foreach ($models as $model) {
            $chartData[] = $model::whereBetween(
                'dateofapprehension',
                [$from, $to]
            )->count();
        }

        /* ===== TABLE DATA ===== */
        $tableData = collect();

        if ($case === 'all') {
            foreach ($models as $model) {
                $tableData = $tableData->merge(
                    $model::whereBetween(
                        'dateofapprehension',
                        [$from, $to]
                    )
                    ->get()
                );
            }
            $tableData = $tableData->sortBy('firstname')->values();
        } else {
            $tableData = $models[$case]
                ::whereBetween('dateofapprehension', [$from, $to])
                ->orderBy('firstname', 'asc')
                ->get();
        }

        return response()->json([
            'chartData' => $chartData,
            'tableData' => $tableData,

            'totals' => [
                'illegal_drugs' => $total_illegal_drugs,
                'illegal_activities' => $total_illegal_activities,
                'property_crimes' => $total_property_crimes,
                'vehicle_crimes' => $total_vehicle_crimes,
                'crimes_against_person' => $total_crime_againts_person,
                'warrants' => $total_warrants,
            ]
        ]);
    }

    /* =========================
        PDF EXPORT (FULL DATA)
    ==========================*/
    public function exportPDF()
    {
        $data = [
            'Methamphetamine'  => Methamphetamine::count(),
            'Marijuana'        => Marijuana::count(),
            'Gambling'         => Gambling::count(),
            'Firearm'          => Firearm::count(),
            'Logging'          => Logging::count(),
            'Fishing'          => Fishing::count(),
            'Theft'            => Theft::count(),
            'Robbery'          => Robbery::count(),
            'Carnap'           => Carnap::count(),
            'Rape'             => Rape::count(),
            'Murder'           => Murder::count(),
            'Homicide'         => Homicide::count(),
            'Injury'           => Injury::count(),
            'WantedPerson'     => WantedPerson::count(),
            'MostWantedPerson' => MostWantedPerson::count(),
        ];

        $pdf = Pdf::loadView('admin.generatereport.pdf', compact('data'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Crime_Report_Full.pdf');
    }
}
