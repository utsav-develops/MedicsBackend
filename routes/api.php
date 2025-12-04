<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('promo', 'PromoCodeController@promo');
Route::get('test/{id}', 'App\Http\Controllers\BookingController@rate_calculation');

//Workplace
Route::post('workplace/booking_details', 'App\Http\Controllers\BookingDetailsController@booking_details');
Route::post('workplace/get_referral_message', 'App\Http\Controllers\ReferralController@get_referral_message');
Route::post('workplace/get_cancellation_reasons', 'App\Http\Controllers\BookingDetailsController@get_cancellation_reasons');
Route::get('test/{staff_id}/{lat}/{lng}', 'App\Http\Controllers\BookingController@get_shared_current_work');

//Route::post('workplace/get_rate', 'App\Http\Controllers\BookingController@get_rate');
Route::post('workplace/work_cancel', 'App\Http\Controllers\BookingController@work_cancel_by_workplace');
Route::post('staff/work_cancel', 'App\Http\Controllers\BookingController@work_cancel_by_staff');
Route::post('get_subscription_list', 'App\Http\Controllers\WorkplaceController@get_subscription_list');
Route::post('add_subscription', 'App\Http\Controllers\WorkplaceController@add_subscription');
Route::post('workplace/get_subscription_details', 'App\Http\Controllers\WorkplaceController@get_subscription_details');

//staff
Route::post('staff/get_zones', 'App\Http\Controllers\StaffController@get_zones');
Route::post('staff/get_specialities', 'App\Http\Controllers\StaffController@get_specialities');
Route::post('staff/get_documents', 'App\Http\Controllers\StaffController@get_documents');
Route::post('staff/update_document', 'App\Http\Controllers\StaffController@update_document');
Route::post('staff/profile_picture_update', 'App\Http\Controllers\StaffController@profile_picture_update');
Route::post('staff/profile_update', 'App\Http\Controllers\StaffController@profile_update');
Route::get('staff/booking_list', 'App\Http\Controllers\BookingDetailsController@staff_booking_list');
Route::get('staff/booking_details', 'App\Http\Controllers\BookingDetailsController@staff_booking_details');
Route::post('staff/policy', 'App\Http\Controllers\PrivacyPolicyController@staff_policy');
Route::post('staff/policies', 'App\Http\Controllers\PrivacyPolicyController@staff_policies');
Route::post('staff/my_bookings', 'App\Http\Controllers\BookingController@staff_bookings');
Route::post('staff/change_statuses', 'App\Http\Controllers\BookingController@change_statuses');
Route::get('calculate_earnings/{id}', 'App\Http\Controllers\BookingController@calculate_earnings');
Route::post('staff/add_rating', 'App\Http\Controllers\StaffController@add_rating');
//Route::post('booking/send_mail', 'App\Http\Controllers\BookingController@booking_completeion_mail');
Route::post('stripe_payment', 'App\Http\Controllers\WorkplaceController@stripe_payment');
Route::post('workplace_offers', 'App\Http\Controllers\WorkplaceController@workplace_offers');
Route::post('update_view_status', 'App\Http\Controllers\WorkplaceController@update_view_status');
Route::post('direct_booking', 'App\Http\Controllers\BookingController@direct_booking');
Route::get('create_reward/{id}', 'App\Http\Controllers\BookingController@create_reward');
Route::post('spot_booking_otp', 'App\Http\Controllers\BookingController@spot_booking_otp');
Route::post('send_invoice', 'App\Http\Controllers\BookingController@send_invoice');
Route::post('staff/register_query', 'App\Http\Controllers\StaffController@register_query');
Route::post('get_gender', 'App\Http\Controllers\WorkplaceController@get_gender');
Route::post('get_work_type', 'App\Http\Controllers\BookingDetailsController@get_work_type');
Route::post('get_package', 'App\Http\Controllers\WorkplaceController@get_package');
Route::get('getPackages', 'App\Http\Controllers\BookingDetailsController@getPackages');
Route::get('packages', 'App\Http\Controllers\PackageController@index');
Route::post('staff/booking_completion_details', 'StaffController@booking_completion_details');
Route::post('staff/booking_completion_details', 'App\Http\Controllers\StaffController@booking_completion_details');
Route::post('accept_policies', 'App\Http\Controllers\PrivacyPolicyController@accept_policies');
Route::post('staff/check_policies', 'App\Http\Controllers\PrivacyPolicyController@check_policies');


Route::get('booking_later','App\Http\Controllers\BookingController@booking_later');
Route::post('speciality_details', 'App\Http\Controllers\StaffController@speciality_details');
Route::get('staff_earnings/{id}', 'App\Http\Controllers\BookingController@get_today_staff_earnings');
Route::post('get_access_token', 'App\Http\Controllers\BookingController@get_access_token');
Route::get('make_call/{type}/{work_id}', 'App\Http\Controllers\BookingController@make_call');
Route::get('verify_caller_id', 'App\Http\Controllers\BookingController@verify_caller_id');
Route::post('get_drop_addresses', 'App\Http\Controllers\BookingController@get_drop_addresses');
Route::post('get_stops', 'App\Http\Controllers\BookingController@get_stops');
Route::post('staff/get_referral_message', 'App\Http\Controllers\ReferralController@get_staff_referral_message');
Route::post('workplace/alert_message', 'App\Http\Controllers\WorkplaceController@alert_message');
Route::post('image_upload', 'App\Http\Controllers\CommonController@image_upload');
Route::post('get_ongoing_work_details', 'App\Http\Controllers\BookingController@get_ongoing_work_details');
Route::post('staff/get_ongoing_work_details_shared', 'App\Http\Controllers\BookingController@get_ongoing_work_details_shared');
Route::post('hiring_booking_details', 'App\Http\Controllers\BookingController@hiring_booking_details');
Route::post('get_patient_types', 'App\Http\Controllers\BookingController@get_patient_types');
Route::post('staff/hiring_status_change', 'App\Http\Controllers\BookingController@hiring_status_change');
Route::post('staff/hiring_accept_reject', 'App\Http\Controllers\BookingController@hiring_accept_reject');
Route::post('staff/hiring_cancel_by_staff', 'App\Http\Controllers\BookingController@hiring_cancel_by_staff');
Route::post('staff/get_cancellation_reasons', 'App\Http\Controllers\BookingController@get_cancellation_reasons');
Route::post('workplace/get_hire_bookings', 'App\Http\Controllers\BookingController@get_workplace_hire_bookings');
Route::post('staff/get_hire_bookings', 'App\Http\Controllers\BookingController@get_staff_hire_bookings');
Route::post('staff/booking_hiring_confirm', 'App\Http\Controllers\BookingController@booking_hiring_confirm');
Route::post('workplace/get_hiring_staffs_list', 'App\Http\Controllers\BookingController@get_hiring_staffs_list');
Route::post('workplace/staff_hiring_request', 'App\Http\Controllers\BookingController@staff_hiring_request');
Route::post('workplace/all_staff_hiring_request', 'App\Http\Controllers\BookingController@all_staff_hiring_request');
Route::post('workplace/hiring_cancel', 'App\Http\Controllers\BookingController@hiring_cancel_by_workplace');


//Workplaces
Route::post('workplace/get_home', 'App\Http\Controllers\WorkplaceController@get_home');
Route::post('workplace/get_documents', 'App\Http\Controllers\WorkplaceController@get_documents');
Route::post('workplace/update_document', 'App\Http\Controllers\WorkplaceController@update_document');
Route::post('workplace/get_estimation_rate', 'App\Http\Controllers\BookingController@get_estimation_rate');
Route::post('workplace/add_favourite', 'App\Http\Controllers\WorkplaceController@add_favourite');
Route::post('workplace/get_wallet', 'App\Http\Controllers\WorkplaceController@get_wallet');
Route::post('workplace/add_wallet', 'App\Http\Controllers\WorkplaceController@add_wallet');
Route::post('workplace/get_about', 'App\Http\Controllers\WorkplaceController@get_about');
Route::post('workplace/add_sos_contact', 'App\Http\Controllers\WorkplaceController@add_sos_contact');
Route::post('workplace/delete_sos_contact', 'App\Http\Controllers\WorkplaceController@delete_sos_contact');
Route::post('workplace/sos_contact_list', 'App\Http\Controllers\WorkplaceController@sos_contact_list');
Route::post('workplace/sos_sms', 'App\Http\Controllers\WorkplaceController@sos_sms');
Route::post('workplace/add_complaint', 'App\Http\Controllers\WorkplaceController@add_complaint');
Route::post('workplace/get_complaint_sub_category', 'App\Http\Controllers\WorkplaceController@get_complaint_sub_categories');
Route::post('workplace/get_complaint_category', 'App\Http\Controllers\WorkplaceController@get_complaint_categories');
Route::post('workplace/check_surge', 'App\Http\Controllers\BookingController@check_surge');
Route::post('workplace/payment_methods', 'App\Http\Controllers\WorkplaceController@payment_methods');
Route::post('workplace/check_email', 'App\Http\Controllers\WorkplaceController@check_email');
Route::post('workplace/register', 'App\Http\Controllers\WorkplaceController@register');
Route::post('workplace/get_speciality_categories', 'App\Http\Controllers\WorkplaceController@get_speciality_categories');
Route::post('workplace/get_zone', 'App\Http\Controllers\WorkplaceController@get_zone');
Route::post('workplace/delete_favourite', 'App\Http\Controllers\WorkplaceController@delete_favourite');
Route::post('workplace/update_email', 'App\Http\Controllers\WorkplaceController@update_email');
Route::post('workplace/profile_update', 'App\Http\Controllers\WorkplaceController@profile_update');
Route::post('workplace/faq', 'App\Http\Controllers\WorkplaceController@faq');
Route::post('workplace/get_favourites', 'App\Http\Controllers\WorkplaceController@get_favourites');
Route::post('workplace/check_phone', 'App\Http\Controllers\WorkplaceController@check_phone');
Route::post('workplace/my_bookings', 'App\Http\Controllers\BookingController@workplace_bookings');
Route::post('workplace/get_notification_messages', 'App\Http\Controllers\WorkplaceController@get_workplace_notification_messages');
Route::post('workplace/forgot_password', 'App\Http\Controllers\WorkplaceController@forgot_password');
Route::post('workplace/login', 'App\Http\Controllers\WorkplaceController@login');
Route::post('workplace/privacy_policies', 'App\Http\Controllers\WorkplaceController@privacy_policies');
Route::post('workplace/accept_policies', 'App\Http\Controllers\WorkplaceController@accept_policies');
Route::post('workplace/check_policies', 'App\Http\Controllers\PrivacyPolicyController@check_workplace_policies');
Route::post('workplace/favourites_status', 'App\Http\Controllers\WorkplaceController@favourites_status');

Route::post('workplace/profile_picture_upload', 'App\Http\Controllers\WorkplaceController@profile_picture_upload');
Route::post('workplace/profile_picture_update', 'App\Http\Controllers\WorkplaceController@profile_picture_update');
Route::post('workplace/promo_codes', 'App\Http\Controllers\BookingController@promo_codes');
Route::post('workplace/add_rating', 'App\Http\Controllers\WorkplaceController@add_rating');
Route::post('workplace/reset_password', 'App\Http\Controllers\WorkplaceController@reset_password');
Route::post('workplace/booking_list', 'App\Http\Controllers\WorkplaceController@booking_list');
Route::post('workplace/cancellation_policy', 'App\Http\Controllers\WorkplaceController@get_cancellation_policy');
Route::post('workplace/get_tips', 'App\Http\Controllers\BookingController@get_tips');
Route::post('workplace/add_tip', 'App\Http\Controllers\BookingController@add_tip');
Route::get('workplace/app_settings', 'App\Http\Controllers\WorkplaceController@app_settings');
Route::post('workplace/get_profile', 'App\Http\Controllers\WorkplaceController@get_profile');
Route::post('workplace/booking_confirm', 'App\Http\Controllers\BookingController@booking_confirm');
Route::post('workplace/work_details', 'App\Http\Controllers\BookingController@workplace_work_details');
Route::post('workplace/get_bill', 'App\Http\Controllers\BookingController@get_bill');
Route::post('workplace/work_request_cancel', 'App\Http\Controllers\BookingController@work_request_cancel_by_workplace');
Route::post('workplace/get_payment_intent', 'App\Http\Controllers\BookingController@get_payment_intent');
Route::post('workplace/change_phone', 'App\Http\Controllers\WorkplaceController@change_phone');
Route::post('workplace/update_phone', 'App\Http\Controllers\WorkplaceController@update_phone');


//Staffs
Route::post('staff/withdrawal_history', 'App\Http\Controllers\StaffController@staff_withdrawal_history');
Route::post('staff/withdrawal_request', 'App\Http\Controllers\StaffController@staff_withdrawal_request');
Route::post('staff/payment_methods', 'App\Http\Controllers\StaffController@payment_methods');
Route::post('staff/add_wallet', 'App\Http\Controllers\StaffController@add_wallet');
Route::post('staff/wallet', 'App\Http\Controllers\StaffController@staff_wallet');
Route::post('staff/speciality_type_list', 'App\Http\Controllers\StaffController@speciality_type_list');
Route::post('staff/speciality_update', 'App\Http\Controllers\StaffController@speciality_update');
Route::post('staff/register', 'App\Http\Controllers\StaffController@register');
Route::get('staff/app_settings', 'App\Http\Controllers\StaffController@app_settings');
Route::post('staff/check_phone', 'App\Http\Controllers\StaffController@check_phone');
Route::post('staff/change_phone', 'App\Http\Controllers\StaffController@change_phone');
Route::post('staff/login', 'App\Http\Controllers\StaffController@login');
Route::post('staff/forgot_password', 'App\Http\Controllers\StaffController@forgot_password');
Route::post('staff/reset_password', 'App\Http\Controllers\StaffController@reset_password');
Route::post('staff/update_phone', 'App\Http\Controllers\StaffController@update_phone');
Route::post('staff/change_online_status', 'App\Http\Controllers\StaffController@change_online_status');
Route::post('staff/dashboard', 'App\Http\Controllers\StaffController@staff_dashboard');
Route::post('staff/get_heatmap_coordinates', 'App\Http\Controllers\BookingController@get_heatmap_coordinates');
Route::post('staff/get_about', 'App\Http\Controllers\StaffController@get_about');
Route::post('staff/add_sos_contact', 'App\Http\Controllers\StaffController@add_sos_contact');
Route::post('staff/delete_sos_contact', 'App\Http\Controllers\StaffController@delete_sos_contact');
Route::post('staff/sos_contact_list', 'App\Http\Controllers\StaffController@sos_contact_list');
Route::post('staff/get_profile', 'App\Http\Controllers\StaffController@get_profile');
Route::post('staff/faq', 'App\Http\Controllers\StaffController@faq');
Route::post('staff/accept', 'App\Http\Controllers\BookingController@work_accept');
Route::post('staff/reject', 'App\Http\Controllers\BookingController@work_reject');
Route::post('staff/work_request_details', 'App\Http\Controllers\BookingController@work_request_details');
Route::post('staff/work_details', 'App\Http\Controllers\BookingController@staff_work_details');
Route::post('staff/change_work_status', 'App\Http\Controllers\BookingController@change_work_status');
Route::post('staff/get_bill', 'App\Http\Controllers\BookingController@get_bill');
Route::post('staff/get_notification_messages', 'App\Http\Controllers\StaffController@get_workplace_notification_messages');
Route::post('staff/tutorials', 'App\Http\Controllers\StaffController@get_tutorials');
Route::post('staff/earnings', 'App\Http\Controllers\StaffController@staff_earnings');
Route::post('staff/get_kyc', 'App\Http\Controllers\StaffController@get_bank_kyc_details');
Route::post('staff/update_kyc', 'App\Http\Controllers\StaffController@bank_kyc_update');
Route::post('staff/profile_image_upload', 'App\Http\Controllers\StaffController@profile_image_upload');
Route::post('staff/get_staff_settings', 'App\Http\Controllers\StaffController@get_staff_settings');
Route::post('staff/change_staff_settings', 'App\Http\Controllers\StaffController@change_staff_settings');
Route::post('staff/get_staff_payment_intent', 'App\Http\Controllers\BookingController@get_staff_payment_intent');
Route::post('staff/get_staff_rating', 'App\Http\Controllers\StaffController@get_staff_rating');
Route::post('staff/privacy_policies', 'App\Http\Controllers\StaffController@privacy_policies');
Route::post('staff/sos_sms', 'App\Http\Controllers\StaffController@sos_sms');

//EHR
Route::post('categories', 'App\Http\Controllers\CategoryController@getAllCategories');
Route::post('categories/{categoryId}/subcategories', 'App\Http\Controllers\CategoryController@getSubCategories');
Route::post('subcategories/{subCategoryId}/items', 'App\Http\Controllers\CategoryController@getCategoryItems');
Route::post('items/{itemId}/options', 'App\Http\Controllers\CategoryController@getCategoryItemOptions');
Route::post('options/{parentOptionId}/nested', 'App\Http\Controllers\CategoryController@getNestedOptions');

// eMAR Routes
Route::post('emar', 'App\Http\Controllers\eMARController@index');
Route::post('emar/{id}', 'App\Http\Controllers\eMARController@show');
Route::post('emar/store', 'App\Http\Controllers\eMARController@store');
Route::post('emar/{id}/update', 'App\Http\Controllers\eMARController@update');
Route::post('emar/{id}/delete', 'App\Http\Controllers\eMARController@destroy');

// eMAR Reminders Routes
Route::post('emarreinders', 'App\Http\Controllers\eMARRemindersController@index');
Route::post('emarreinders/{id}', 'App\Http\Controllers\eMARRemindersController@show');
Route::post('emarreinders/store', 'App\Http\Controllers\eMARRemindersController@store');
Route::post('emarreinders/{id}/update', 'App\Http\Controllers\eMARRemindersController@update');
Route::post('emarreinders/{id}/delete', 'App\Http\Controllers\eMARRemindersController@destroy');

// eMAR Stock Routes
Route::post('emarstock', 'App\Http\Controllers\eMARStockController@index');
Route::post('emarstock/{id}', 'App\Http\Controllers\eMARStockController@show');
Route::post('emarstock/store', 'App\Http\Controllers\eMARStockController@store');
Route::post('emarstock/{id}/update', 'App\Http\Controllers\eMARStockController@update');
Route::post('emarstock/{id}/delete', 'App\Http\Controllers\eMARStockController@destroy');


// Medication Routes
Route::get('medications', 'App\Http\Controllers\MedicationController@index');
Route::get('medications/{id}', 'App\Http\Controllers\MedicationController@show');
Route::post('medications', 'App\Http\Controllers\MedicationController@store');
Route::put('medications/{id}', 'App\Http\Controllers\MedicationController@update');
Route::delete('medications/{id}', 'App\Http\Controllers\MedicationController@destroy');

// Custom Routes
Route::get('medicationDetails', 'App\Http\Controllers\MedicationController@getMedicationDetails');
Route::put('emar/{id}', 'App\Http\Controllers\MedicationController@updateEmar');
