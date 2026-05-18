<?php

use App\Http\Controllers\CoffreController;
use App\Http\Controllers\CustomAuthController;
use App\Http\Controllers\PremiereController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('index', [CustomAuthController::class, 'dashboard']);
Route::post('custom-login', [CustomAuthController::class, 'customLogin']);
Route::get('logout', [CustomAuthController::class, 'signOut'])->name('logout');

Route::get('/', function () {

if (Auth::check()) {
        return redirect()->intended('index');
    }

    return view('auth.login-cover');
});
Route::get('register', function () {
    return view('auth.register-cover');
});
Route::get('forgot', function () {
    return view('auth.forgot-password-cover');
});
Route::get('two-step', function () {
    return view('auth.two-step-verification-cover');
});
Route::get('reset', function () {
    return view('auth.reset-password-cover');
});
Route::get('change', function () {
    return view('auth.success-cover');
});


Route::get('privacy', function () {
    return view('terms.privacy-policy');
});
Route::get('terms', function () {
    return view('terms.terms-and-conditions');
});

// Tableau de bord
Route::get('patient', function () {
    return view('patient.dashboard.patient-dashboard');
});

// Patient
Route::get('patient-appointments', function () {
    return view('patient.patient-appointments');
});
Route::resource('patient-doctors', PremiereController::class);
Route::get('patient-bilan', function () {
    return view('patient.patient-bilan');
});
Route::get('patient-techniques', function () {
    return view('patient.patient-techniques');
});
Route::get('patient-maladies', function () {
    return view('patient.patient-maladies');
});
Route::get('patient-consultations', function () {
    return view('patient.patient-consultations');
});
Route::resource('patient-coffre', CoffreController::class);
Route::post('patient-coffre-details', [CoffreController::class, 'details']);
Route::get('patient-medicaments', function () {
    return view('patient.patient-medicaments');
});
Route::get('patient-appointment-details', function () {
    return view('patient.patient-appointment-details');
});
Route::get('patients-doctor-details', function () {
    return view('patient.patients-doctor-details');
});
Route::get('patient-profile-settings', function () {
    return view('patient.settings.patient-profile-settings');
});
Route::get('patient-password-settings', function () {
    return view('patient.settings.patient-password-settings');
});
Route::get('patient-invoices', function () {
    return view('patient.patient-invoices');
});
Route::get('patient-invoice-details', function () {
    return view('patient.patient-invoice-details');
});
