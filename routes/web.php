<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DBlocController;
use App\Http\Controllers\DClientController;
use App\Http\Controllers\DDocumentController;
use App\Http\Controllers\DDocumentEcheanceController;
use App\Http\Controllers\DDocumentHeaderController;
use App\Http\Controllers\DImageController;
use App\Http\Controllers\DOpointmentController;
use App\Http\Controllers\DProjectController;
use App\Http\Controllers\DPropertyController;
use App\Http\Controllers\DPropertyPriceController;
use App\Http\Controllers\PAppointmentTypeController;
use App\Http\Controllers\PBankListController;
use App\Http\Controllers\PClientCategoryController;
use App\Http\Controllers\PClientTypeController;
use App\Http\Controllers\PClientTypePeopleController;
use App\Http\Controllers\PDocumentHeaderTypeController;
use App\Http\Controllers\PNatureController;
use App\Http\Controllers\PPieceController;
use App\Http\Controllers\PPreferenceController;
use App\Http\Controllers\PPropertyTypeController;
use App\Http\Controllers\PStateController;
use App\Http\Controllers\PTVAController;
use App\Http\Controllers\PTypeEcheanceController;
use App\Http\Controllers\PUsageTypeController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\UserController;
use App\Http\Resources\DImageResources\DImageCollection;
use App\Models\DOpointment;
use App\Models\PClientCategory;
use App\Models\PNature;
use App\Models\PState;
use Illuminate\Auth\Middleware\Authorize;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Contracts\Role;

/*
|--------------------------------------------------------------------------
| Routes
|--------------------------------------------------------------------------
|
| Here is where you can register routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the " middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::post('login', [AuthController::class, 'login']);
Route::get('logout', [AuthController::class, 'logout']);
Route::get('xsrf-token', function () {
    return response()->json(['csrf_token' => csrf_token()]);
});

Route::middleware('auth:sanctum')->group(function () {
    // Route::group(['middleware' => [Authorize::using('create users')]], function () {
    //     Route::resource('/users', UserController::class);
    // });
    // 'prefix' => 'setting'
    Route::get('stats', [StatsController::class, 'index']);
    Route::get('logged-user', [AuthController::class, 'loggedInUser']);
    Route::group(['middleware' => ['role:admin']], function () {
        Route::get('/roles', [UserController::class, 'getRoles']);
        Route::resource('/users', UserController::class);
        Route::prefix('users')->group(function () {
            // Route::put('/users/{id}/disable', [UserController::class, 'disable']);
            Route::put('/{id}/toggle-status', [UserController::class, 'toggleUserStatus'])->middleware('can:edit users');
        });
    });
    Route::resource('/property/types', PPropertyTypeController::class);
    Route::resource('/usage/types', PUsageTypeController::class);
    Route::resource('/appointment/types', PAppointmentTypeController::class);
    Route::resource('/client/categories', PClientCategoryController::class);
    Route::resource('/client/types', PClientTypeController::class);
    Route::resource('/client/natures', PClientTypePeopleController::class);
    Route::resource('/document/types', PDocumentHeaderTypeController::class);
    Route::resource('/preferences', PPreferenceController::class);
    Route::resource('/clients', DClientController::class);
    Route::resource('/echeance/types', PTypeEcheanceController::class);
    Route::prefix('clients')->group(function () {
        Route::get('/{id}/appointments', [DClientController::class, 'getClientAppointments'])->middleware('can:view users');
        Route::get('/{id}/documents', [DClientController::class, 'getClientDocuments'])->middleware('can:view users');
        Route::post('/{id}/documents', [DClientController::class, 'addClientDocuments'])->middleware('can:edit users');
        Route::put('/{id}/disable', [DClientController::class, 'disableClient']);
        Route::delete('/documents/{id}', [DClientController::class, 'deleteClientDocument'])->middleware('can:edit users');
        Route::get('/{id}/download-all-documents', [DClientController::class, 'downloadAllDocuments'])->middleware('can:view users');
    });

    Route::prefix('states')->group(function () {
        Route::get('/', [PStateController::class, 'index'])->middleware('can:view states');
        Route::post('/', [PStateController::class, 'store'])->middleware('can:create states');
        Route::put('/{id}', [PStateController::class, 'update'])->middleware('can:edit states');
        Route::get('/{id}', [PStateController::class, 'show'])->middleware('can:view states');
        Route::delete('/{id}', [PStateController::class, 'destroy'])->middleware('can:delete states');
    });

    Route::prefix('nature')->group(function () {
        Route::get('/', [PNatureController::class, 'index'])->middleware('can:view states');
        Route::post('/', [PNatureController::class, 'store'])->middleware('can:create states');
        Route::put('/{id}', [PNatureController::class, 'update'])->middleware('can:edit states');
        Route::get('/{id}', [PNatureController::class, 'show'])->middleware('can:view states');
        Route::delete('/{id}', [PNatureController::class, 'destroy'])->middleware('can:delete states');
    });


    Route::prefix('projects')->group(function () {
        Route::get('/', [DProjectController::class, 'index'])->middleware('can:view projects');
        Route::post('/', [DProjectController::class, 'store'])->middleware('can:create projects');
        Route::put('/{id}', [DProjectController::class, 'update'])->middleware('can:edit projects');
        Route::get('/{id}', [DProjectController::class, 'show'])->middleware('can:view projects');
        Route::get('/{id}/blocs', [DProjectController::class, 'getProjectBlocs'])->middleware('can:view projects');
        Route::get('/{id}/properties', [DProjectController::class, 'getProjectPropeties'])->middleware('can:view projects');
        Route::get('/{id}/images', [DProjectController::class, 'getProjectImages'])->middleware('can:view projects');
        Route::get('/{id}/documents', [DProjectController::class, 'getProjectDocuments'])->middleware('can:view projects');
        Route::delete('/{id}', [DProjectController::class, 'destroy'])->middleware('can:delete projects');
        Route::get('/{id}/blocs', [DBlocController::class, 'projectblocs'])->middleware('can:view blocs');
        Route::post('/{id}/documents', [DProjectController::class, 'createProjectDocuments'])->middleware('can:create projects');
        Route::post('/{id}/images', [DProjectController::class, 'createProjectImages'])->middleware('can:create projects');
        Route::put('/{id}/availibility', [DProjectController::class, 'updateProjectAvailability'])->middleware('can:edit projects');
        Route::put('/{id}/change/state', [DProjectController::class, 'changeProjectState'])->middleware('can:edit projects');
        Route::get('/{id}/download-all-documents', [DProjectController::class, 'downloadAllDocuments'])->middleware('can:view projects');
    });
    Route::prefix('blocs')->group(function () {
        Route::get('/', [DBlocController::class, 'index'])->middleware('can:view blocs');
        Route::post('/', [DBlocController::class, 'store'])->middleware('can:create blocs');
        Route::put('/{id}', [DBlocController::class, 'update'])->middleware('can:edit blocs');
        Route::get('/{id}', [DBlocController::class, 'show'])->middleware('can:view blocs');
        Route::delete('/{id}', [DBlocController::class, 'destroy'])->middleware('can:delete blocs');
    });
    Route::prefix('properties')->group(function () {
        Route::get('/', [DPropertyController::class, 'index'])->middleware('can:view properties');
        Route::post('/', [DPropertyController::class, 'store'])->middleware('can:create properties');
        Route::put('/{id}', [DPropertyController::class, 'update'])->middleware('can:edit properties');
        Route::get('/{id}', [DPropertyController::class, 'show'])->middleware('can:view properties');
        Route::get('/{id}/blocs', [DPropertyController::class, 'getPropertyBlocs'])->middleware('can:view properties');
        Route::delete('/{id}', [DPropertyController::class, 'destroy'])->middleware('can:delete properties');
        Route::put('/{id}/usage', [DPropertyController::class, 'updatePropertyTypeUsage'])->middleware('can:edit properties');
        Route::put('/{id}/state', [DPropertyController::class, 'updatePropertyState'])->middleware('can:edit properties');
        Route::post('/{id}/documents', [DPropertyController::class, 'createPropertyDocuments'])->middleware('can:create properties');
        Route::post('/{id}/images', [DPropertyController::class, 'createPropertyImages'])->middleware('can:create properties');
        Route::get('/{id}/images', [DPropertyController::class, 'getPropertyImages'])->middleware('can:view properties');
        Route::get('/{id}/documents', [DPropertyController::class, 'getPropertyDocuments'])->middleware('can:view properties');
        Route::put('/{id}/change/state', [DPropertyController::class, 'changePropertyState'])->middleware('can:edit properties');
        Route::get("/{id}/download-all-documents", [DPropertyController::class, 'downloadAllDocuments'])->middleware('can:view properties');
    });

    Route::prefix('property')->group(function () {
        Route::get('/prices', [DPropertyPriceController::class, 'index'])->middleware('can:view properties');
        Route::post('/prices', [DPropertyPriceController::class, 'store'])->middleware('can:create properties');
        Route::put('/prices/{id}', [DPropertyPriceController::class, 'update'])->middleware('can:edit properties');
        Route::get('/prices/{id}', [DPropertyPriceController::class, 'show'])->middleware('can:view properties');
        Route::delete('/prices/{id}', [DPropertyPriceController::class, 'destroy'])->middleware('can:delete properties');
        Route::post('/{idProperty}/list/prices', [DPropertyPriceController::class, 'generatePrices'])->middleware('can:create properties');
    });

    Route::prefix('files')->group(function () {
        Route::get('/document/{id}', [DDocumentController::class, 'viewDocument'])->middleware('can:view files');
        Route::get('/document/{id}/download', [DDocumentController::class, 'downloadDocument'])->middleware('can:view files');
        // Route::get('/image/{id}', [DImageController::class, 'viewImage'])->middleware('can:view files');
        Route::delete('/document/{id}', [DDocumentController::class, 'destroy'])->middleware('can:delete files');
        Route::put('/document/{id}/status', [DDocumentController::class, 'updateStatus'])->middleware('can:edit files');
        Route::delete('/image/{id}', [DImageController::class, 'destroy'])->middleware('can:delete files');
    });

    Route::prefix('documents')->group(function () {
        Route::get('/', [DDocumentHeaderController::class, 'index'])->middleware('can:view contracts');
        Route::post('/', [DDocumentHeaderController::class, 'store'])->middleware('can:create contracts');
        Route::put('/{id}', [DDocumentHeaderController::class, 'update'])->middleware('can:edit contracts');
        Route::get('/{id}', [DDocumentHeaderController::class, 'show'])->middleware('can:view contracts');
        Route::delete('/{id}', [DDocumentHeaderController::class, 'destroy'])->middleware('can:delete contracts');
        Route::put('/{id}/change/nature', [DDocumentHeaderController::class, 'changeDocumentNature'])->middleware('can:edit contracts');
        Route::put('/{id}/change/state', [DDocumentHeaderController::class, 'changeDocumentState'])->middleware('can:edit contracts');
        Route::get('/{id}/pdf', [DDocumentHeaderController::class, 'generateDocument'])->middleware('can:view contracts');
        Route::post('/{id}/appointment', [DDocumentHeaderController::class, 'CreateDocumentAppointment'])->middleware('can:edit contracts');
        Route::post('/{id}/files', [DDocumentHeaderController::class, 'addDocuments'])->middleware('can:edit contracts');
        Route::get('/{id}/appointments', [DDocumentHeaderController::class, 'getDocumentAppointments'])->middleware('can:edit contracts');
        Route::get('/list/properties', [DPropertyController::class, 'getPropertiesForOffer'])->middleware('can:create contracts');
        Route::post('/list/calculated', [DDocumentHeaderController::class, 'calculDocumentHeader'])->middleware('can:edit contracts');
        Route::get('/{idProperty}/property', [DDocumentHeaderController::class, 'getPropertyDocument'])->middleware('can:view contracts');
        Route::post('/{id}/echeances', [DDocumentEcheanceController::class, 'store'])->middleware('can:create contracts');
        Route::get('/{id}/echeances', [DDocumentEcheanceController::class, 'getEcheanceDocument'])->middleware('can:view contracts');
        Route::get('/{id}/files', [DDocumentHeaderController::class, 'getDocumentFiles'])->middleware('can:view contracts');
        Route::put('/{id}/echeances', [DDocumentEcheanceController::class, 'updateDocumentEcheances'])->middleware('can:edit contracts');
    });
    Route::prefix('appointments')->group(function () {
        Route::get('/', [DOpointmentController::class, 'index'])->middleware('can:view meetings');
        Route::post('/', [DOpointmentController::class, 'store'])->middleware('can:create meetings');
        Route::put('/{id}', [DOpointmentController::class, 'update'])->middleware('can:edit meetings');
        Route::get('/{id}', [DOpointmentController::class, 'show'])->middleware('can:view meetings');
        Route::delete('/{id}', [DOpointmentController::class, 'destroy'])->middleware('can:delete meetings');
        Route::put('/{id}/change/state', [DOpointmentController::class, 'changeAppointmentState'])->middleware('can:edit meetings');
    });

    Route::prefix('echeances')->group(function () {
        Route::get('/', [DDocumentEcheanceController::class, 'index'])->middleware('can:view contracts');
        Route::put('/{id}', [DDocumentEcheanceController::class, 'update'])->middleware('can:edit contracts');
        Route::get('/{id}', [DDocumentEcheanceController::class, 'show'])->middleware('can:view contracts');
        Route::get('/list/banks', [PBankListController::class, 'index'])->middleware('can:view contracts');
        Route::delete('/{id}', [DDocumentEcheanceController::class, 'destroy'])->middleware('can:delete contracts');
    });

    Route::prefix('stats')->group(function () {
        Route::get('/properties', [StatsController::class, 'propertyStats'])->middleware('can:create propreties');
        Route::get('/properties/sold', [StatsController::class, 'soldProperties'])->middleware('can:create propreties');
        Route::get('/properties/type', [StatsController::class, 'propertyTypeStats'])->middleware('can:create propreties');
        Route::get('/document/validation', [StatsController::class, 'documentStats'])->middleware('can:create contracts');
        Route::get('/document/amounts', [StatsController::class, 'documentAmountMonthly'])->middleware('can:create contracts');
        Route::get('/document/offre', [StatsController::class, 'offreToStats'])->middleware('can:create contracts');

    });

    Route::prefix('pieces')->group(function () {
        Route::get('/', [PPieceController::class, 'index']);
        Route::post('/', [PPieceController::class, 'create']);
        Route::delete('/{entitled}', [PPieceController::class, 'destroy']);
    });

    Route::prefix('user-notifications')->group(function () {
        Route::get('/', [UserController::class, 'getNotifications'])->name('user-notifications');
        Route::post('/vue', [UserController::class, 'markNotificationsRead'])->name('user-notifications.read');
        Route::post('/{id}/vue', [UserController::class, 'markSingleNotificationRead'])->name('user-notifications.vue');
    });
    Route::get('/tvas', [PTVAController::class, 'index']);
});
