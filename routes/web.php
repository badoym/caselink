<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminPoliceOfficer;

use App\Http\Controllers\AdminBarangayController;

use App\Http\Controllers\AdminDrugsAllController;
use App\Http\Controllers\AdminDrugsMethamphetamine;
use App\Http\Controllers\AdminDrugsMarijuana;

use App\Http\Controllers\AdminIllegalActivitiesGambling;
use App\Http\Controllers\AdminIllegalActivitiesLooseFirearms;
use App\Http\Controllers\AdminIllegalActivitiesIllegalLogging;
use App\Http\Controllers\AdminIllegalActivitiesIllegalFishing;

use App\Http\Controllers\AdminPropertyCrimeTheft;
use App\Http\Controllers\AdminPropertyCrimeRobbery;
use App\Http\Controllers\AdminPropertyCrimeCarnapping;

use App\Http\Controllers\AdminVehicleCrimeCarnapping;
use App\Http\Controllers\AdminVehicleCrimeMotorcycle;

use App\Http\Controllers\AdminCrimesAgainstPersonsRape;
use App\Http\Controllers\AdminCrimesAgainstPersonsMurder;
use App\Http\Controllers\AdminCrimesAgainstPersonsHomicide;
use App\Http\Controllers\AdminCrimesAgainstPersonsPhysicalInjury;

use App\Http\Controllers\AdminWarrantsWantedPerson;
use App\Http\Controllers\AdminWarrantsMostWantedPerson;

use App\Http\Controllers\AdminGenerateReport;


use App\Http\Controllers\UserDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Admin routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.index');

        //Police Officer Route
        Route::get('/policeofficer', [AdminPoliceOfficer::class, 'index'])->name('policeofficer.index');
        Route::post('/policeofficer/store', [AdminPoliceOfficer::class, 'store'])->name('policeofficer.store');
        Route::put('/policeofficer/update/{officer}', [AdminPoliceOfficer::class, 'update'])->name('policeofficer.update');

        //Barangay Route
        Route::get('/barangay', [AdminBarangayController::class, 'index'])->name('barangay.index');
        Route::post('/barangay/store', [AdminBarangayController::class, 'store'])->name('barangay.store');
        Route::put('/barangay/update/{barangay}', [AdminBarangayController::class, 'update'])->name('barangay.update');

        //Illegal Drugs Route
        Route::get('/drugsmethamphetamine', [AdminDrugsMethamphetamine::class, 'index'])->name('drugs.methamphetamine.index');
        Route::post('/drugsmethamphetamine/store', [AdminDrugsMethamphetamine::class, 'store'])->name('drugs.methamphetamine.store');
        Route::put('/drugsmethamphetamine/update/{drug}', [AdminDrugsMethamphetamine::class, 'update'])->name('drugs.methamphetamine.update');

        Route::get('/drugsmarijuana', [AdminDrugsMarijuana::class, 'index'])->name('drugs.marijuana.index');
        Route::post('/drugsmarijuana/store', [AdminDrugsMarijuana::class, 'store'])->name('drugs.marijuana.store');
        Route::put('/drugsmarijuana/update/{drug}', [AdminDrugsMarijuana::class, 'update'])->name('drugs.marijuana.update');

        //Illegal Activities
        Route::get('/gambling', [AdminIllegalActivitiesGambling::class, 'index'])->name('illegalactivities.gambling.index');
        Route::post('/gambling/store', [AdminIllegalActivitiesGambling::class, 'store'])->name('illegalactivities.gambling.store');
        Route::put('/gambling/update/{gambling}', [AdminIllegalActivitiesGambling::class, 'update'])->name('illegalactivities.gambling.update');

        Route::get('/loosefirearms', [AdminIllegalActivitiesLooseFirearms::class, 'index'])->name('illegalactivities.loosefirearms.index');
        Route::post('/losefirearms/store', [AdminIllegalActivitiesLooseFirearms::class, 'store'])->name('illegalactivities.loosefirearms.store');
        Route::put('losefirearms/update/{losefirearms}', [AdminIllegalActivitiesLooseFirearms::class, 'update'])->name('illegalactivities.loosefirearms.update');

        Route::get('/illegallogging', [AdminIllegalActivitiesIllegalLogging::class, 'index'])->name('illegalactivities.illegallogging.index');
        Route::post('/illegallogging/store', [AdminIllegalActivitiesIllegalLogging::class, 'store'])->name('illegalactivities.illegallogging.store');
        Route::put('/illegallogging/update/{logging}', [AdminIllegalActivitiesIllegalLogging::class, 'update'])->name('illegalactivities.illegallogging.update');

        Route::get('/illegalfishing', [AdminIllegalActivitiesIllegalFishing::class, 'index'])->name('illegalactivities.illegalfishing.index');
        Route::post('/illegalfishing/store', [AdminIllegalActivitiesIllegalFishing::class, 'store'])->name('illegalactivities.illegalfishing.store');
        Route::put('/illegalfishing/update/{fishing}', [AdminIllegalActivitiesIllegalFishing::class, 'update'])->name('illegalactivities.illegalfishing.update');

        //Property Crimes
        Route::get('/theft', [AdminPropertyCrimeTheft::class, 'index'])->name('propertycrimes.theft.index');
        Route::post('/theft/store', [AdminPropertyCrimeTheft::class, 'store'])->name('propertycrimes.theft.store');
        Route::put('/theft/update/{theft}', [AdminPropertyCrimeTheft::class, 'update'])->name('propertycrimes.theft.update');

        Route::get('/robbery', [AdminPropertyCrimeRobbery::class, 'index'])->name('propertycrimes.robbery.index');
        Route::post('/robbery/store', [AdminPropertyCrimeRobbery::class, 'store'])->name('propertycrimes.robbery.store');
        Route::put('/robbery/update/{robbery}', [AdminPropertyCrimeRobbery::class, 'update'])->name('propertycrimes.robbery.update');

        Route::get('/carnapping', [AdminPropertyCrimeCarnapping::class, 'index'])->name('propertycrimes.carnapping.index');
        Route::post('/carnapping/store', [AdminPropertyCrimeCarnapping::class, 'store'])->name('propertycrimes.carnapping.store');
        Route::put('/carnapping/update/{carnap}', [AdminPropertyCrimeCarnapping::class, 'update'])->name('propertycrimes.carnapping.update');

        //Vehicle Crimes
        Route::get('/carnappings', [AdminVehicleCrimeCarnapping::class, 'index'])->name('vehiclecrimes.carnapping.index');
        Route::post('/carnapping/stores', [AdminVehicleCrimeCarnapping::class, 'store'])->name('vehiclecrimes.carnapping.store');
        Route::put('/carnapping/updates/{carnap}', [AdminVehicleCrimeCarnapping::class, 'update'])->name('vehiclecrimes.carnapping.update');

        Route::get('/motorcycle', [AdminVehicleCrimeMotorcycle::class, 'index'])->name('vehiclecrimes.motorcycle.index');
        Route::post('/motorcycle/store', [AdminVehicleCrimeMotorcycle::class, 'store'])->name('vehiclecrimes.motorcycle.store');
        Route::put('/motorcycle/update/{motorcycle}', [AdminVehicleCrimeMotorcycle::class, 'update'])->name('vehiclecrimes.motorcycle.update');

        //Crime Agains Persons
        Route::get('/rape', [AdminCrimesAgainstPersonsRape::class, 'index'])->name('crimesagainstpersons.rape.index');
        Route::post('/rape/store', [AdminCrimesAgainstPersonsRape::class, 'store'])->name('crimesagainstpersons.rape.store');
        Route::put('/rape/update/{rape}', [AdminCrimesAgainstPersonsRape::class, 'update'])->name('crimesagainstpersons.rape.update');

        Route::get('/murder', [AdminCrimesAgainstPersonsMurder::class, 'index'])->name('crimesagainstpersons.murder.index');
        Route::post('/murder/store', [AdminCrimesAgainstPersonsMurder::class, 'store'])->name('crimesagainstpersons.murder.store');
        Route::put('/murder/update/{murder}', [AdminCrimesAgainstPersonsMurder::class, 'update'])->name('crimesagainstpersons.murder.update');

        Route::get('/homecide', [AdminCrimesAgainstPersonsHomicide::class, 'index'])->name('crimesagainstpersons.homecide.index');
        Route::post('/homecide/store', [AdminCrimesAgainstPersonsHomicide::class, 'store'])->name('crimesagainstpersons.homecide.store');
        Route::put('/homecide/update/{homecide}', [AdminCrimesAgainstPersonsHomicide::class, 'update'])->name('crimesagainstpersons.homecide.update');

        Route::get('/physicalinjury', [AdminCrimesAgainstPersonsPhysicalInjury::class, 'index'])->name('crimesagainstpersons.physicalinjury.index');
        Route::post('/physicalinjury/store', [AdminCrimesAgainstPersonsPhysicalInjury::class, 'store'])->name('crimesagainstpersons.physicalinjury.store');
        Route::put('/physicalinjury/update/{injury}', [AdminCrimesAgainstPersonsPhysicalInjury::class, 'update'])->name('crimesagainstpersons.physicalinjury.update');


        //Warrants
        Route::get('/wantedperson', [AdminWarrantsWantedPerson::class, 'index'])->name('warrants.wantedperson.index');
        Route::post('/wantedperson/store', [AdminWarrantsWantedPerson::class, 'store'])->name('warrants.wantedperson.store');
        Route::put('/wantedperson/update/{wanted_people}', [AdminWarrantsWantedPerson::class, 'update'])->name('warrants.wantedperson.update');

        Route::get('/mostwantedperson', [AdminWarrantsMostWantedPerson::class, 'index'])->name('warrants.mostwantedperson.index');
        Route::post('/mostwantedperson/store', [AdminWarrantsMostWantedPerson::class, 'store'])->name('warrants.mostwantedperson.store');
        Route::put('/mostwantedperson/update/{most_wanted_people}', [AdminWarrantsMostWantedPerson::class, 'update'])->name('warrants.mostwantedperson.update');

        //Generate Reports
        Route::get('/admin/generate-report', [AdminGenerateReport::class, 'index'])->name('admin.report.index');
        Route::get('/admin/generate-report/ajax', [AdminGenerateReport::class, 'ajaxData'])->name('admin.report.ajax');
        Route::get('/admin/generate-report/pdf', [AdminGenerateReport::class, 'exportPDF'])->name('admin.report.pdf');
        

    });

    // User routes
    Route::middleware('user')->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard.index');

    });
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
