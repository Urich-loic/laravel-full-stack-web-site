<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\passController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SliderController;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\PasswordController;
use Livewire\Volt\Volt;

Route::get('/', function () {
    $brands = DB::table('brands')->get();
    $sliders = DB::table('slides')->get();
    $about = DB::table('abouts')->first();
    $multi_pics = DB::table('multi_pics')->get();
    return view('front.index',compact('brands', 'sliders','about', 'multi_pics') );
})->name('home');


Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

Route::get('about', function () {
    return view('about');
})->name('about');

Route::get('contact', function () {
    return view('contact');
})->name('contact');


Route::get('dashboard', function () {
    $users = User::all();
    return view('admin.index', compact('users'));
})->name('dashboard')->middleware(['auth']);


Route::get('accounts', function () {
    // $users = User::all();
    $users = DB::table('users')->get();
    return view('accounts', compact('users'));
})->name('accounts')->middleware(['auth', 'verified']);


Route::get('/categories/all', [CategoryController::class, "All_cat"])->name('categories');
Route::post('/categories', [CategoryController::class, "store"])->name('store');
Route::get('/category/edit/{id}', [CategoryController::class, "edit"])->name('edit');
Route::patch('/category/update/{id}', [CategoryController::class, "update"])->name('update');
Route::delete('/softdelete/delete/{id}', [CategoryController::class, "destroy"])->name('softDelete');
Route::delete('/p-delete/category/{id}', [CategoryController::class, "pdestroy"])->name('pdestroy');
Route::get('/category/restore/{id}', [CategoryController::class, "restore"])->name('restore');


// Brand Routes

Route::get('/brand/all', [BrandController::class, 'index'])->name('brand');
Route::get('/brand/edit/{id}', [BrandController::class, 'Edit'])->name('edit');
Route::post('/brand/all', [BrandController::class, 'Store'])->name('store');
Route::patch('/brand/update/{id}', [BrandController::class, 'Update'])->name('Update');
Route::delete('/brand/delete/{id}', [BrandController::class, 'Destroy'])->name('Destroy');


// Multi images Routes
Route::get('/multi/images', [BrandController::class, 'MultiImages'])->name('images');
Route::post('/multi/images', [BrandController::class, 'storeImg'])->name('storeImg');



// Master admin routes

Route::post('/user/logout/', [BrandController::class,'logout'])->name('logout');

// slider
Route::get('slider/all', [SliderController::class, 'allSlides'])->name('slides');
Route::delete('/slider/delete/{id}', [SliderController::class, 'destroy'])->name('destroy');
Route::get('/create', [SliderController::class, 'create'])->name('create');
Route::post('create/all', [SliderController::class, 'PostSlide'])->name('PostSlide');


// Admin about routes
Route::get('/admin/about', [AboutController::class, 'index'])->name('index');
Route::get('/admin/about/create', [AboutController::class, 'createAbout'])->name('createAbout');
Route::post('/admin/about/create', [AboutController::class, 'storeAbout'])->name('storeAbout');
Route::get('/admin/about/edit/{id}', [AboutController::class, 'editAbout'])->name('editAbout');
Route::Patch('/admin/about/update/{id}', [AboutController::class, 'PosteditAbout'])->name('PosteditAbout');
Route::delete('/admin/about/delete/{id}', [AboutController::class, 'deleteAbout'])->name('deleteAbout');

// Services routes
Route::get('/admin/services', [ServiceController::class, 'index'])->name('serviceIndex');
Route::get('/admin/services/create', [ServiceController::class, 'createService'])->name('createService');
Route::post('/admin/services/create', [ServiceController::class, 'storeService'])->name('storeService');
Route::post('/admin/services/edit/{id}', [ServiceController::class, 'editService'])->name('editService');
Route::delete('/admin/services/delete/{id}', [ServiceController::class, 'deleteService'])->name('deleteService');


// portfolio page
Route::get('/portfolio', [AboutController::class, 'getPorfolio'])->name('portfolio');


// contact page
Route::get('/admin/contact', [ContactController::class, 'index'])->name('index');
Route::get('/admin/contact/create', [ContactController::class, 'create'])->name('create');
Route::post('/admin/contact/create', [ContactController::class, 'store'])->name('store');
Route::get('/admin/contact/edit/{id}', [ContactController::class, 'edit'])->name('edit');
Route::patch('/admin/contact/update/{id}', [ContactController::class, 'update'])->name('update');
Route::delete('/admin/contact/create', [ContactController::class, 'store'])->name('store');
Route::get('/contact', [ContactController::class, 'contact'])->name('contact');


// front Contact actions
Route::post('/contact', [ContactController::class, 'storeSubmittedForm'])->name('storeSubmittedForm');
Route::get('/admin/messages', [ContactController::class, 'messages'])->name('messages');
Route::delete('/admin/messages/delete/{id}', [ContactController::class, 'deleteMessage'])->name('deleteMessage');


// front user password

Route::get('/admin/user-profile/password', [passController::class, 'cPass'])->name('cPass');
Route::post('/admin/user-profile/password/update', [passController::class, 'updatePass'])->name('updatePass');


// front user profile
Route::get('/admin/user-profile', [passController::class, 'userProfile'])->name('user-profile');
Route::get('/admin/user-profile/update', [passController::class, 'userProfileUpdate'])->name('userProfileUpdate');
Route::post('/admin/user-profile/update', [passController::class, 'updateProfileInformation'])->name('updateProfileInformation');



require __DIR__ . '/auth.php';
