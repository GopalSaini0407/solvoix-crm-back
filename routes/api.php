<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::namespace('\App\Http\Controllers\Api\v1')
    ->middleware('api_log')
    ->prefix('v1')
    ->group(function(){
        Route::namespace('User')
        ->prefix('user')
        ->group(function(){
            Route::post('/register','AuthController@postRegisterUser');
            Route::post('/login','AuthController@validateUser');
            
            //Secured Routes
            Route::middleware('auth:api')
            ->group(function(){
                Route::get('/logout','AuthController@logoutUser');
                Route::get('/profile','AuthController@getUserProfile');
                Route::post('/profile','AuthController@postUserProfile');

                //Contacts Routes
                Route::post('/contacts','ContactsController@getContacts');
                Route::post('/save/contacts/field','ContactsController@saveContactField');
                Route::post('/update/contacts/field/{id}','ContactsController@updateContactField');
                Route::post('/contacts/field/priority/update/{id}','ContactsController@updateContactFieldPriority');
                Route::get('/get/contacts/fields','ContactsController@getContactFormFields');
                Route::post('/save/contact','ContactsController@saveContact');
                Route::post('/update/contact/{id?}','ContactsController@updateContact');
                Route::get('/contact/activity/log/{id?}','ContactsController@contactActivityLog');

               
                //Leads Routes
                Route::post('/leads','LeadsController@getLeads');

            });
        });

    });

/*Route::get('/v1/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');*/
