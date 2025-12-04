<?php

use Illuminate\Routing\Router;
use App\Admin\Controllers\BranchController;
use App\Admin\Controllers\BranchStaffController;
use Illuminate\Support\Facades\Route;
use App\Admin\Controllers\UserCategorySelectionController;




Admin::routes();

Route::group([
    'prefix'        => config('admin.route.prefix'),
    'namespace'     => config('admin.route.namespace'),
    'middleware'    => config('admin.route.middleware'),
], function (Router $router) {
    $router->get('/', 'HomeController@index')->name('admin.home');
    $router->get('tracking', 'HomeController@tracking');
    $router->get('dispatch_panel', 'HomeController@dispatch_panel');
    $router->get('create_zones/{id}', 'HomeController@create_zone');
    $router->get('view_zones/{id}', 'HomeController@view_zone');
    $router->get('live_chat', 'HomeController@live_chat');
    $router->get('get-speciality-category', 'GeneralController@GetSpecialityCategory');
    $router->get('get_delivery_speciality_type', 'GeneralController@GetDeliverySpecialityType');
    $router->get('get_speciality_type', 'GeneralController@GetSpecialityType');
    $router->get('get-staffs', 'GeneralController@GetStaffs');
    $router->get('get_complaint_category', 'GeneralController@GetComplaintCategory');
    $router->get('get_complaint_sub_category', 'GeneralController@GetComplaintSubCategory');
    $router->get('get_zones', 'GeneralController@GetZones');
    $router->resource('app-settings', AppSettingController::class); 
    $router->resource('cancellation-reasons', CancellationReasonController::class); 
    $router->resource('twillio-settings', TwillioSettingController::class);
    $router->resource('cancellation-settings', CancellationSettingController::class);
    $router->resource('work-settings', WorkSettingController::class);
    $router->resource('faqs', FaqController::class);
    $router->resource('user-types', UserTypeController::class);
    $router->resource('privacy-policies', PrivacyPolicyController::class);
    $router->resource('tcp-acceptance', TcpAcceptanceController::class);
    $router->resource('payment-methods', PaymentMethodController::class);
    $router->resource('promo-codes', PromoCodeController::class);
    $router->resource('referral-settings', ReferralSettingController::class);
    $router->resource('speciality-categories', SpecialityCategoryController::class);
    $router->resource('complaint-categories', ComplaintCategoryController::class); 
    $router->resource('tax-lists', TaxListController::class);    
    $router->resource('mail-contents', MailContentController::class);
    $router->resource('complaints', ComplaintController::class);
    $router->resource('workplaces', WorkplaceController::class); 
    $router->resource('workplace-subscription-histories', WorkplaceSubscriptionHistoryController::class); 
    $router->resource('staffs', StaffController::class);
    $router->resource('staff-specialities', StaffSpecialityController::class);
    $router->resource('staff-sos-contacts', StaffSosContactController::class);
    $router->resource('feature-settings', FeatureSettingController::class);
    $router->resource('contact-settings', ContactSettingController::class);
    $router->resource('complaint-sub-categories', ComplaintSubCategoryController::class);
    $router->resource('notification-messages', NotificationMessageController::class);
    $router->resource('messages', MessageController::class);
    $router->resource('countries', CountryController::class);
    $router->resource('currencies', CurrencyController::class);
    $router->resource('workplace-wallet-histories', WorkplaceWalletHistoryController::class);
    $router->resource('staff-withdrawals', StaffWithdrawalController::class);
    $router->resource('staff-earnings', StaffEarningController::class);
    $router->resource('staff-wallet-histories', StaffWalletHistoryController::class);
    $router->resource('staff-bank-kyc-details', StaffBankKycDetailController::class);
    $router->resource('works', WorkController::class);
    $router->resource('staff-tutorials', StaffTutorialController::class);
    $router->resource('booking-statuses', BookingStatusController::class);
    $router->resource('workplace-offers', WorkplaceOfferController::class);
    $router->resource('rate-management', RateManagementController::class);
    $router->resource('payment-types', PaymentTypeController::class);
    $router->resource('instant-offers', InstantOfferController::class);
    $router->resource('lucky-offers', LuckyOfferController::class);
    $router->resource('scratch-card-settings', ScratchCardSettingController::class);
    $router->get('get_offers', 'GeneralController@getOffers');
    $router->resource('staff-queries', StaffQueryController::class);
    $router->resource('workplace-sos-contacts', WorkplaceSosContactController::class);
    $router->resource('work-types', WorkTypeController::class);
    $router->resource('daily-rate-managements', DailyRateManagementController::class);
    $router->resource('shared-rate-managements', SharedRateManagementController::class);
    $router->resource('outstation-rate-managements', OutstationRateManagementController::class);
    $router->resource('packages', PackageController::class);
    $router->resource('rental-rate-managements', RentalRateManagementController::class);
    $router->resource('work-request-statuses', WorkRequestStatusController::class);
    $router->resource('staff-work-requests', StaffWorkRequestController::class);
    $router->resource('user-promo-histories', UserPromoHistoryController::class);
    $router->resource('work-requests', WorkRequestController::class);
    $router->resource('payment-histories', PaymentHistoryController::class);
    $router->resource('ratings', RatingsController::class);
    $router->resource('feature-settings', FeatureSettingController::class);
    $router->resource('statuses', StatusController::class);
    $router->resource('staff_recharges', StaffRechargeController::class);
    $router->get('view_documents/{id}', 'ViewDocumentController@index');
    $router->resource('workplace-favourites', WorkplaceFavouriteController::class);
    $router->resource('work-sub-types', WorkSubTypeController::class);
    $router->resource('delivery-rate-managements', DeliveryRateManagementController::class);
    $router->resource('dispatch-workplaces', DispatchWorkplaceController::class);    
    $router->resource('dispatch-staffs', DispatchStaffController::class);
    $router->resource('dispatch-works', DispatchWorkController::class);
    $router->resource('stops', StopController::class);
    $router->resource('staff_tips', StaffTipController::class);
    $router->resource('subscriptions', SubscriptionController::class);
    $router->resource('zones', ZoneController::class);
    $router->resource('shared-work-settings', SharedWorkSettingController::class);
    $router->resource('speciality-slug', SpecialitySlugController::class);
    $router->resource('app_versions', AppVersionController::class);
    
    //Staff hiring 
    $router->resource('staff-hiring-rate-managements', StaffHiringRateManagementController::class);
    $router->resource('staff-hiring-requests', StaffHiringRequestController::class);
    $router->resource('staff-hiring-statuses', StaffHiringStatusController::class);
    
    //Surge
    $router->resource('surge-settings', SurgeSettingController::class);
    $router->resource('surge-rate-settings', SurgeRateSettingController::class);
    
    //dispatch
    $router->resource('create-works', CreateWorkController::class);
    $router->resource('dispatch-works', DispatchWorkController::class);


    //tasks
    $router->resource('tasks', TaskController::class);
    $router->patch('tasks/{task}/complete', 'TaskController@markAsCompleted')->name('admin.tasks.complete');
    $router->post('tasks/import', 'TaskController@import');
   
   
// Branch routes
Route::resource('branches', 'BranchController')->except(['edit', 'update']);
Route::get('branches/{id}/edit', 'BranchController@edit')->name('branches.edit');
Route::post('branches/{id}', 'BranchController@update')->name('branches.update');

Route::group(['middleware' => ['auth:admin', 'checkrole:administrator,pokhara_branch_manager,sub_admin,kathmandu_manager']], function () {
    Route::resource('branch-staffs', 'BranchStaffController');
    Route::get('/admin/branch-staffs', 'Admin\BranchStaffController@index');
    Route::get('/admin/branch', 'Admin\BranchController@index');
    Route::resource('staff', 'App\Admin\Controllers\BranchStaffController')->middleware('check.branch');
});

// Categories routes
$router->resource('categories', CategoryController::class);
$router->resource('category-items', CategoryItemController::class);
$router->resource('sub-categories', SubCategoryController::class);
$router->resource('user-category-selections', UserCategorySelectionController::class);




});


