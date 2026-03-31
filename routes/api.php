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
                Route::get('/get/contacts/fields','ContactsController@getContactFormFields');
                Route::post('/save/contact','ContactsController@saveContact');
                Route::post('/update/contact/{id?}','ContactsController@updateContact');
                Route::get('/contact/delete/{id?}','ContactsController@deleteContact');
                Route::get('/contact/export/csv','ContactsController@exportContactCSV');
                Route::get('/contact/activity/log/{id?}','ContactsController@contactActivityLog');

                //Custom Fields Routes
                Route::post('/save/custom/field','CustomFieldsController@saveField');
                Route::post('/update/custom/field','CustomFieldsController@updateField');
                Route::post('/custom/field/priority/update/{id}','CustomFieldsController@updateFieldPriority');
               
                //Leads Routes
                Route::get('/lead-stages','LeadsController@getLeadStages');
                Route::post('/lead-stage/add','LeadsController@postAddLeadStage');
                Route::post('/lead-stage/update/{id?}','LeadsController@postUpdateLeadStage');
                Route::post('/lead-stage/changePriority/{id?}','LeadsController@postUpdateLeadStagePriority');
                Route::get('/lead-channels','LeadChannelsController@getLeadChannels');
                Route::post('/lead-channels/add','LeadChannelsController@postAddLeadChannel');
                Route::post('/lead-channels/update/{id?}','LeadChannelsController@postUpdateLeadChannel');
                Route::post('/leads','LeadsController@getLeads');
                Route::post('/leads/add','LeadsController@addLeads');
                Route::get('/get/leads/fields','LeadsController@getLeadsFormFields');
                Route::post('/save/lead','LeadsController@saveLead');
                Route::post('/update/lead/{id?}','LeadsController@updateLead');
                Route::get('/lead/delete/{id?}','LeadsController@deleteLead');
                Route::get('/lead/activity/log/{id?}','LeadsController@leadActivityLog');
                Route::get('/lead/export/csv','LeadsController@exportLeadCSV');
            });
        });

    });

/*Route::get('/v1/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');*/
