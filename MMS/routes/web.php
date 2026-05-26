<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CustomerContactController;
use App\Http\Controllers\CustomerController;


Route::get('/', function () {
    return view('welcome');
});

// Route in used country
Route::get('/get-states/{country_id}', [StateController::class, 'getStates']);
Route::prefix('country')->group(function () {
    Route::get('/', [CountryController::class, 'index'])->name('country.index');
    Route::get('/create', [CountryController::class, 'create'])->name('country.create');
    Route::post('/store', [CountryController::class, 'store'])->name('country.store');
    Route::get('/edit/{id}', [CountryController::class, 'edit'])->name('country.edit');
    Route::put('/update/{id}', [CountryController::class, 'update'])->name('country.update');
    Route::delete('/delete/{id}', [CountryController::class, 'destroy'])->name('country.destroy');
});


// Route in used state
Route::prefix('states')->group(function () {
    Route::get('/', [StateController::class, 'index'])->name('states.index');
    Route::get('/create', [StateController::class, 'create'])->name('states.create');
    Route::post('/store', [StateController::class, 'store'])->name('states.store');
    Route::get('/edit/{id}', [StateController::class, 'edit'])->name('states.edit');
    Route::put('/update/{id}', [StateController::class, 'update'])->name('states.update');
    Route::delete('/delete/{id}', [StateController::class, 'destroy'])->name('states.destroy');
});


//Route in used citys
Route::prefix('citys')->group(function()
{
    
    Route::get('/', [CityController::class, 'index'])->name('city.index');
    Route::get('/create', [CityController::class, 'create'])->name('city.create');
    Route::post('/store', [CityController::class, 'store'])->name('city.store');
    Route::get('/edit/{id}', [CityController::class, 'edit'])->name('city.edit');
    Route::put('/update/{id}', [CityController::class, 'update'])->name('city.update');
    Route::delete('/delete/{id}', [CityController::class, 'destroy'])->name('city.destroy');
    

});




Route::prefix('customer')->group(function () {
    /**
     * Customer List
     */
  Route::get('/',
        [CustomerController::class, 'index']
    )->name('customers.index');

    /**
     * Create Form
     */
    Route::get('/create',
        [CustomerController::class, 'create']
    )->name('customer.create');

    /**
     * Store Customer
     */
    Route::post('/store',
        [CustomerController::class, 'store']
    )->name('customer.store');

    /**
     * Edit Form
     */

    Route::get('/edit/{id}',
        [CustomerController::class, 'edit']
    )->name('customer.edit');

    /**
     * Update Customer
     */

    Route::put('/update/{id}',
        [CustomerController::class, 'update']
    )->name('customer.update');

    /**
     * Delete Customer
     */

    Route::delete('/delete/{id}',
        [CustomerController::class, 'destroy']
    )->name('customer.destroy');

});

/**
 * Country → States
 */
Route::get('/get-states/{country_id}',

    [CustomerController::class, 'getStates']

);

Route::get('/get-cities/{state_id}',

    [CustomerController::class, 'getCities']

);





// Route::resource('states', StateController::class);






// Route::resource('cities', CityController::class);
// Route::resource('customer-contacts', CustomerContactController::class);
// Route::resource('customers', CustomerController::class);

// Route::get('/get-state-data/{id}', [CityController::class, 'getStateData']);