<?php
// use App\Http\Controllers\UsersController;

use App\Http\Controllers\UiController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\DashboardsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\HomesController;
use App\Http\Controllers\PetTypesController;
use App\Http\Controllers\PetsController;
use App\Http\Controllers\AdoptionsController;
use App\Http\Controllers\AdoptionRequestsController;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\CommentsController;
use App\Http\Controllers\AnnouncementsController;
use App\Http\Controllers\SlotsController;
use App\Http\Controllers\AppointmentsController;
use App\Http\Controllers\PlansController;
use App\Http\Controllers\SubscriptionsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/* AdminAuth Route */
Route::prefix('admin')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    Route::middleware('auth')->group(function () {
        Route::get('/dashboards-index', [DashboardsController::class, 'index'])->name('/dashboards-index');
        Route::get('/ui-index', [UiController::class, 'index'])->name('ui-index');
        
       

        
    });
    
});

/* User Route */
 Route::get('/users-index',[UsersController::class,'index'])->name('users-index');
 Route::get('/users-create',[UsersController::class,'create'])->name('users-create');
 Route::post('/users-store',[UsersController::class,'store'])->name('users-store');
 Route::get('/users-edit/{id}',[UsersController::class,'edit'])->name('users-edit');
 Route::post('/users-update',[UsersController::class,'update'])->name('users-update');
 Route::get('/users-delete/{id}',[UsersController::class,'delete'])->name('users-delete');


// Homes/
Route::get('/homes-index',[HomesController::class,'index'])->name('homes-index');

// Pets/
Route::get('/pets-show',[PetsController::class,'show'])->name('pets-show');
// Route::get('/pets-view',[PetsController::class,'view'])->name('pets-view');
Route::get('/pets-index',[PetsController::class,'index'])->name('pets-index');
Route::get('/pets-create',[PetsController::class,'create'])->name('pets-create');
Route::post('/pets-store',[PetsController::class,'store'])->name('pets-store');
Route::get('/pets-edit/{id}',[PetsController::class,'edit'])->name('pets-edit');
Route::post('/pets-update',[PetsController::class,'update'])->name('pets-update');
Route::get('/pets-delete/{id}',[PetsController::class,'delete'])->name('pets-delete');


// Adoptions/
Route::get('/adoptions-index',[AdoptionsController::class,'index'])->name('adoptions-index');
Route::get('/adoptions-create',[AdoptionsController::class,'create'])->name('adoptions-create');
Route::post('/adoptions-store',[AdoptionsController::class,'store'])->name('adoptions-store');
Route::get('/adoptions-edit/{id}',[AdoptionsController::class,'edit'])->name('adoptions-edit');
Route::post('/adoptions-update',[AdoptionsController::class,'update'])->name('adoptions-update');
Route::get('/adoptions-delete/{id}',[AdoptionsController::class,'delete'])->name('adoptions-delete');
Route::get('adoptions/{id}', [AdoptionsController::class, 'view'])->name('adoptions-view');

// Messages/
Route::get('/messages-index',[MessagesController::class,'index'])->name('messages-index');
Route::get('/messages-create',[MessagesController::class,'create'])->name('messages-create');
Route::post('/messages-store',[MessagesController::class,'store'])->name('messages-store');
// Route::get('/messages-edit/{id}',[MessagesController::class,'edit'])->name('messages-edit');
// Route::post('/messages-update',[MessagesController::class,'update'])->name('messages-update');
// Route::get('/messages-delete/{id}',[MessagesController::class,'delete'])->name('messages-delete');

// Comments/
// Route::get('/ui/show/{petId}', [AdoptionrequestsController::class, 'show'])->name('ui-show');
Route::get('/comments-index',[CommentsController::class,'index'])->name('comments-index');
Route::get('/comments-create',[CommentsController::class,'create'])->name('comments-create');
Route::post('/comments-store',[CommentsController::class,'store'])->name('comments-store');
Route::get('/comments-edit/{id}',[CommentsController::class,'edit'])->name('comments-edit');
Route::post('/comments-update',[CommentsController::class,'update'])->name('comments-update');
Route::get('/comments-delete/{id}',[CommentsController::class,'delete'])->name('comments-delete');

/* Pet_type Route */
Route::get('/petTypes-index',[PetTypesController::class,'index'])->name('petTypes-index');
Route::get('/petTypes-create',[PetTypesController::class,'create'])->name('petTypes-create');
Route::post('/petTypes-store',[PetTypesController::class,'store'])->name('petTypes-store');
Route::get('/petTypes-edit/{id}',[PetTypesController::class,'edit'])->name('petTypes-edit');
Route::post('/petTypes-update',[PetTypesController::class,'update'])->name('petTypes-update');
Route::get('/petTypes-delete/{id}',[PetTypesController::class,'delete'])->name('petTypes-delete');

/* Announcements Route */
Route::get('/announcements-index',[AnnouncementsController::class,'index'])->name('announcements-index');
Route::get('/announcements-create',[AnnouncementsController::class,'create'])->name('announcements-create');
Route::post('/announcements-store',[AnnouncementsController::class,'store'])->name('announcements-store');
Route::get('/announcements-edit/{id}',[AnnouncementsController::class,'edit'])->name('announcements-edit');
Route::post('/announcements-update',[AnnouncementsController::class,'update'])->name('announcements-update');
Route::get('/announcements-delete/{id}',[AnnouncementsController::class,'delete'])->name('announcements-delete');


/* Dashboards Route */
Route::get('/dashboards-index',[DashboardsController::class,'index'])->name('dashboards-index');
Route::post('/dashboard/appointments/{id}/cancel', [DashboardsController::class, 'cancelAppointmentRequest'])->name('appointments.cancel');
Route::get('/dashboard/pdf/download', [DashboardsController::class, 'downloadPdf'])->name('dashboards.pdf.download');
Route::get('/dashboards-create',[DashboardsController::class,'create'])->name('dashboards-create');
Route::post('/dashboards-store',[DashboardsController::class,'store'])->name('dashboards-store');
Route::get('/dashboards-edit/{id}',[DashboardsController::class,'edit'])->name('dashboards-edit');
Route::post('/dashboards-update',[DashboardsController::class,'update'])->name('dashboards-update');
Route::get('/dashboards-delete/{id}',[DashboardsController::class,'delete'])->name('dashboards-delete');

/* Slots Route */
Route::get('/slots-index',[SlotsController::class,'index'])->name('slots-index');
Route::get('/slots-create',[SlotsController::class,'create'])->name('slots-create');
Route::post('/slots-create',[SlotsController::class,'store'])->name('slots-store');
Route::get('/slots-edit/{id}',[SlotsController::class,'edit'])->name('slots-edit');
Route::post('/slots-update',[SlotsController::class,'update'])->name('slots-update');
Route::get('/slots-delete/{id}',[SlotsController::class,'delete'])->name('slots-delete');

/* Appointments Route */
Route::get('/appointments-index',[AppointmentsController::class,'index'])->name('appointments-index');
Route::get('/appointments-create',[AppointmentsController::class,'create'])->name('appointments-create');
Route::post('/appointments-create',[AppointmentsController::class,'store'])->name('appointments-store');
Route::get('/appointments-edit/{id}',[AppointmentsController::class,'edit'])->name('appointments-edit');
Route::post('/appointments-update',[AppointmentsController::class,'update'])->name('appointments-update');
Route::get('/appointments-delete/{id}',[AppointmentsController::class,'delete'])->name('appointments-delete');
Route::get('appointments/{id}', [AppointmentsController::class, 'show'])->name('appointments-view');
Route::get('slots-by-date/{date}', [AppointmentsController::class, 'getAvailableSlots'])->name('appointments-get-slots');

// /* Ui Route */
Route::get('/ui-index',[UiController::class,'index'])->name('ui-index');
//Route::get('/ui-index/{id}', [UiController::class, 'index'])->name('ui-index');

Route::get('/ui-show',[UiController::class,'show'])->name('ui-show');








Route::post('/comments-store', [CommentsController::class, 'store'])->name('comments-store');


// Route::get('/ui-view',[UiController::class,'view'])->name('ui-view');
Route::get('/pets/{id}', [UiController::class, 'view'])->name('ui-view');

//Route::get('/ui-account/{id}', [UiController::class, 'account'])->name('ui-account');
Route::get('/ui-account',[UiController::class,'account'])->name('ui-account');
Route::post('/ui-account-update', [UiController::class, 'updateAccount'])->name('ui-account.update');


// web.php (UI routes)
// Route::get('/comments/{petId}', [CommentsController::class, 'getCommentsForPet'])->name('comments-show');
// Route::post('/comments', [CommentsController::class, 'store'])->name('comments-store');



// Adoption Requests/
// Route::get('/adoptionrequests-create/{petId}', [AdoptionrequestsController::class, 'create'])->name('adoptionrequests-create');
Route::get('/adoptionrequests/create/{petId}', [AdoptionrequestsController::class, 'create'])->name('adoptionrequests-create');

// Route::get('/adoptionrequests-create',[AdoptionrequestsController::class,'create'])->name('adoptionrequests-create');
Route::post('/adoptionrequests-store',[AdoptionrequestsController::class,'store'])->name('adoptionrequests-store');

/* Plans Route */
Route::get('/plans-index',[PlansController::class,'index'])->name('plans-index');
Route::get('/plans-create',[PlansController::class,'create'])->name('plans-create');
Route::post('/plans-store',[PlansController::class,'store'])->name('plans-store');
Route::get('/plans-edit/{id}',[PlansController::class,'edit'])->name('plans-edit');
Route::post('/plans-update',[PlansController::class,'update'])->name('plans-update');
Route::get('/plans-delete/{id}',[PlansController::class,'delete'])->name('plans-delete');

/* Subscriptions Route */
Route::get('/subscriptions-index',[SubscriptionsController::class,'index'])->name('subscriptions-index');
Route::get('/subscriptions-create',[SubscriptionsController::class,'create'])->name('subscriptions-create');
Route::post('/subscriptions-store',[SubscriptionsController::class,'store'])->name('subscriptions-store');
Route::get('/subscriptions-edit/{id}',[SubscriptionsController::class,'edit'])->name('subscriptions-edit');
Route::post('/subscriptions-update',[SubscriptionsController::class,'update'])->name('subscriptions-update');
Route::get('/subscriptions-delete/{id}',[SubscriptionsController::class,'delete'])->name('subscriptions-delete');


