<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\AppUsersController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Owner\OwnerController;
use App\Http\Controllers\Owner\OwnerSpaceZoneController;
use App\Http\Controllers\Owner\RateCardController;
use App\Http\Controllers\Owner\VehicleTypeController;
use App\Http\Controllers\Owner\TransactionsController;
use App\Http\Controllers\Owner\CashCollectionsController;
use App\Http\Controllers\Owner\ParkingImageController;
use App\Http\Controllers\Owner\SecurityController;
use App\Http\Controllers\Owner\SpaceController;
use App\Http\Controllers\AdminSpaceController;
use App\Http\Controllers\ParkingSpaceDetailController;
use App\Http\Controllers\ParkingOwnerController;
use App\Http\Controllers\ParkingSpaceController;
use App\Http\Controllers\OffenseTypeController;
use App\Http\Controllers\OffenseLogController;
use App\Http\Controllers\AbandonedController;
use App\Http\Controllers\ChallanController;
use App\Http\Controllers\PavtiController;
use App\Http\Controllers\ParkingTypeController;
use App\Http\Controllers\AdminSlotsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\NotificationTemplateController;
use App\Http\Controllers\RateChartController;
use App\Http\Controllers\CashCollectionController;
use App\Http\Controllers\CashierDashboardController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\VehicleTypesController;
use App\Http\Controllers\Website\UserVehiclesController;
use App\Http\Controllers\Website\WebsiteController;
use App\Http\Controllers\PosTransactionController;
use App\Http\Controllers\PosRefundController;
use App\Http\Controllers\PosTerminalController;
use App\Http\Controllers\PosSettingController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\MembershipPlansController;
use App\Http\Controllers\MembershipTypesController;
use App\Http\Controllers\MembershipHistoryController;
use App\Http\Controllers\Website\PaymentGatewayController;
use App\Http\Controllers\EnforcementReportController;
use App\Http\Controllers\MaintenanceTaskController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketCategoryController;
use App\Http\Controllers\TicketPriorityController;
use App\Http\Controllers\TicketStatusController;
use App\Http\Controllers\TicketReplyController;
use App\Http\Controllers\MaintenanceReportController;
use App\Http\Controllers\MaintenanceAnalyticsController;
use App\Http\Controllers\MaintenanceCalendarController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ParkingSyncController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\FAQCategoryController;
use App\Http\Controllers\EntryGateController;
use App\Http\Controllers\ExitGateController;

Route::get('/clear-cache', function() {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');
    return "Cache is cleared";
});
Route::get('/display', function() {
    \Log::debug( date("d-m-Y (D) H:i:s")); 
 });

Auth::routes();
Route::middleware(['XssSanitizer'])->group(function ()
{
    Route::get('/', function () 
    {
        if (env('DB_DATABASE'))            
            return view('auth.login');
        return redirect('installer');
    });
    
    Route::any('installer',[AdminSettingController::class,'license']);
    
    Route::post('saveEnvData',[AdminSettingController::class,'saveEnvData']);
    Route::post('saveAdminData',[AdminSettingController::class,'saveAdminData']);
    
    Route::post('saveAdminData', [AdminSettingController::class,'setup']);
    
    // Common Route for All Authenticated Users (Super Admin, Area Manager, Cashier, etc.)
    Route::group(['middleware' => ['auth']], function () {
        Route::get('/home', [AdminSettingController::class,'dashboard'])->name('home');
    });

    
    // Super Admin - Access to Everything
    Route::group(['middleware' => ['auth', 'role:Super Admin']], function () {
        Route::resource('user', 'UserController', ['except' => ['show']]);
        Route::get('profile',[ProfileController::class,'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class,'update'])->name('profile.update');
        Route::put('profile/password', [ProfileController::class,'password'])->name('profile.password');
        Route::resource('membership', 'MembershipController');
        Route::resource('membership_types', MembershipTypesController::class);
        Route::resource('membership_plans', MembershipPlansController::class);
        Route::resource('membership-history', MembershipHistoryController::class);
        Route::get('/membership_plans/{id}/payment-status', [MembershipHistoryController::class, 'paymentStatus'])->name('subscription.payment_status');
        Route::post('/membership-history/set-rfid/{id}', [MembershipHistoryController::class, 'setRfid'])->name('subscription.set_rfid');
        Route::resource('vehicle_type', VehicleTypesController::class);
        Route::resource('rate_chart', RateChartController::class);
        Route::get('/zones-by-parking-space/{id}', [RateChartController::class, 'getZonesByParkingSpace']);
        Route::get('zones/{space_id}', [AdminSlotsController::class, 'getZonesByParkingSpace']);

        // Register Routes for Reports
        Route::get('reports/collection-report/export', [App\Http\Controllers\CollectionReportController::class, 'export'])->name('collection-report.export');
        Route::resource('reports/collection-report', 'CollectionReportController');
        Route::resource('reports/parking-report', 'ParkingReportController');
        Route::resource('reports/expense-report', 'ExpenseReportController');
        Route::resource('reports/anpr-report', 'AnprReportController');
        Route::resource('reports/enforcement-report', EnforcementReportController::class)->only(['index']);
        Route::get('reports/enforcement-report/export', [EnforcementReportController::class, 'export'])->name('reports.enforcement-report.export');
        Route::resource('reports/enforcement-summary-report', 'EnforcementSummaryReportController');

        Route::resource('parking-spaces', AdminSpaceController::class);
        Route::resource('parking-space-details', ParkingSpaceDetailController::class);

        Route::resource('menus', MenuController::class);
        Route::resource('user/roles', RolesController::class);
        Route::resource('user/permissions', PermissionController::class);

        Route::get('/offense-types/{id}/charge', [OffenseTypeController::class, 'getCharge']);
        Route::resource('offense-types', OffenseTypeController::class);
        Route::resource('offense-logs', OffenseLogController::class);
        Route::prefix('abandoned')->name('abandoned.')->group(function () {
            Route::get('/', [AbandonedController::class, 'index'])->name('index');
            Route::get('/{offenseLog}/edit', [AbandonedController::class, 'edit'])->name('edit');
            Route::put('/{offenseLog}', [AbandonedController::class, 'update'])->name('update');
            Route::delete('/{offenseLog}', [AbandonedController::class, 'destroy'])->name('destroy');
        });
        Route::resource('challans', ChallanController::class);
        Route::get('/pavti/create/{challan_id}', [PavtiController::class, 'create'])->name('pavtis.create');
        Route::resource('pavtis', PavtiController::class)->except(['create']);
        Route::resource('pos-transactions', PosTransactionController::class);
        Route::resource('pos-terminals', PosTerminalController::class);
        Route::resource('pos-refunds', PosRefundController::class);
        Route::get('pos-settings', [PosSettingController::class, 'index'])->name('pos-settings.index');
        Route::get('pos-settings/edit', [PosSettingController::class, 'edit'])->name('pos-settings.edit');
        Route::put('pos-settings/update', [PosSettingController::class, 'update'])->name('pos-settings.update');

        Route::put('/settings/matrix', [SettingController::class, 'updateMatrixSettings'])->name('setting.matrix');

        Route::resource('cash-management/transactions', TransactionController::class);
        Route::resource('cash-management/cashcollections', CashCollectionController::class);
        Route::get('/get-daily-transaction-amount', [CashCollectionController::class, 'getDailyTransactionAmount'])->name('get.transaction.amount');
        Route::get('/get-collected-dates', [CashCollectionController::class, 'getCollectedDates'])->name('get.collected.dates');

        Route::resource('parkingtypes', ParkingTypeController::class);
        Route::resource('slots', AdminSlotsController::class);

        Route::resource('facilities', 'FacilitiesController');
        Route::resource('faq', 'FAQController');
        Route::resource('faq-categories', 'FAQCategoryController');
        Route::get('parkingOwner', [ParkingOwnerController::class,'adminIndex']);
        Route::get('parkingOwner/{id}/space', [ParkingOwnerController::class,'ownerSpaceDetail']);
        Route::get('space/{id}/verify', [ParkingSpaceController::class,'adminChangeVerify']);
        Route::get('space/{id}/view', [ParkingSpaceController::class,'adminSpaceView']);
        Route::get('parkingUser', [AppUsersController::class,'adminIndex']);
        Route::get('pp', [AdminSettingController::class,'pp']);
        Route::get('tc', [AdminSettingController::class, 'tc']);
        Route::put('tc/update', [AdminSettingController::class, 'updateTc'])->name('tc.update');
        Route::get('website_content', [AdminSettingController::class, 'websiteContent']);
        Route::put('webcontent/update', [AdminSettingController::class, 'updateWebContent'])->name('webcontent.update');
        Route::get('contactus', [AdminSettingController::class, 'contactUs']);
        Route::put('contactus/update', [AdminSettingController::class, 'updateContactUs'])->name('contactus.update');
        Route::get('licenseactive', [AdminSettingController::class,'licenseactive']);
        Route::post('update_license', [AdminSettingController::class,'updateLicense']);
        Route::get('setting', [AdminSettingController::class,'index']);
        Route::get('/test_mail',[AdminSettingController::class,'testMail']);
        Route::get('/dashboard', [AdminSettingController::class,'dashboard']);
        Route::resource('languages', 'LanguageController');
        Route::put('setting/email', [AdminSettingController::class,'updateEmail'])->name('setting.email');
        Route::put('setting/payments', [AdminSettingController::class,'updatePayments'])->name('setting.payments');
        Route::put('setting/general_setting',[AdminSettingController::class,'updateGeneralSetting'])->name('setting.generalsetting');
        Route::put('setting/notification', [AdminSettingController::class,'updateNotification'])->name('setting.notification');
        Route::put('setting/ownerNotification',[AdminSettingController::class,'updateOwnerNotification'])->name('setting.ownerNotification');
        Route::put('setting/guardNotification',[AdminSettingController::class,'updateGuardNotification'])->name('setting.guardNotification');
        Route::put('setting/twilio', [AdminSettingController::class,'updateTwilio'])->name('setting.twilio');
        Route::get('notification_template',[NotificationTemplateController::class,'index']);
        Route::get('edit_notification/{id}',[NotificationTemplateController::class,'edit_notification']);
        Route::post('update_template/{id}',[NotificationTemplateController::class,'update_template']);
        Route::post('/block_parkingOwner/{id}',[AdminSettingController::class,'blockParkingOwner']);


        Route::resource('tickets', TicketController::class);
        Route::resource('ticket-categories', TicketCategoryController::class)->except(['show']);
        Route::resource('ticket-priorities', TicketPriorityController::class)->except(['show']);
        Route::resource('ticket-statuses', TicketStatusController::class)->except(['show']);
        Route::post('/tickets/{ticket}/replies', [TicketReplyController::class, 'store'])->name('tickets.replies.store');
    
        Route::resource('equipment', EquipmentController::class);
        Route::resource('maintenance-tasks', MaintenanceTaskController::class);
        Route::resource('maintenance-logs', MaintenanceLogController::class);
        Route::get('reports/maintenance', [MaintenanceReportController::class, 'index'])->name('reports.maintenance.index');
        Route::get('/maintenance/analytics', [MaintenanceAnalyticsController::class, 'index'])->name('maintenance.analytics');
        Route::get('/maintenance/calendar', [MaintenanceCalendarController::class, 'index'])->name('maintenance.calendar');
        Route::get('/maintenance/calendar/events', [MaintenanceCalendarController::class, 'events'])->name('maintenance.calendar.events');
        Route::post('/maintenance-tasks/{task}/reschedule', [MaintenanceTaskController::class, 'reschedule']);
        Route::post('/maintenance-tasks/calendar-create', [MaintenanceTaskController::class, 'calendarCreate'])->name('maintenance-tasks.calendar-create');
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    
        // Sync routes for web interface
        Route::prefix('setting')->group(function () {
            Route::put('/syncing', 'SettingController@updateSyncSettings')->name('setting.syncing');
            Route::post('/force-sync', 'SettingController@forceSync')->name('setting.force-sync');
            Route::get('/sync-status', 'SettingController@getSyncStatus')->name('setting.sync-status');
            Route::post('/clear-sync-cache', 'SettingController@clearSyncCache')->name('setting.clear-sync-cache');
            Route::post('/test-server-connection', 'SettingController@testServerConnection')->name('setting.test-server-connection');
        });

        // Feedback Management Routes
        Route::resource('feedbacks', FeedbackController::class)->except(['create', 'store', 'edit']);
        Route::put('feedbacks/{feedback}/status', [FeedbackController::class, 'updateStatus'])->name('feedback.update-status');
        Route::get('feedback-analytics', [FeedbackController::class, 'analytics'])->name('feedback.analytics');
    });
    Route::get('selectlanguage/{id}',[LanguageController::class,'SelectLanguage']);
    Route::get('sampleDownloadFile',[LanguageController::class,'sampleDownload']);
    
    /**
     * 
     * Site (Parking Owner) Admin Panel Routes By Default Created
     * 
     * **/
    Route::group(['prefix'=>'owner'], function() {
        Route::group(['middleware'=>'ownerpanel'],function(){
            Route::get('/logout',[OwnerController::class,'logout']);
            Route::get('/dashboard',[OwnerController::class,'index']);
            Route::get('/profile',[OwnerController::class,'profile']);
            Route::POST('/updateprofile',[OwnerController::class,'updateProfile']);
            Route::POST('/changepassword',[OwnerController::class,'changePassword']);
            Route::get('/setting',[OwnerController::class,'setting']);
            Route::POST('/setting/payments',[OwnerController::class,'settingPayments']);
            Route::get('/review',[SpaceController::class,'review']);
            Route::get('/bookuser',[OwnerController::class,'bookuser']);
            Route::POST('/bookingstatus/{id}',[OwnerController::class,'bookingStatus']);
            Route::POST('/bookingPaymentStatus/{id}',[OwnerController::class,'bookingPaymentStatus']);
            Route::get('/membership',[OwnerController::class,'membership']);
            Route::get('/membership_history',[OwnerController::class,'membershipHistory']);
            Route::get('/transection',[OwnerController::class,'transection']);
            Route::post('/transection/custom',[OwnerController::class,'transectionCustom']);
            Route::post('/transectionall',[OwnerController::class,'transectionAll']); 
            Route::post('/purchaseMembership',[OwnerController::class,'purchase_membership']);
            Route::get('/get-collected-dates', [CashCollectionsController::class, 'getCollectedDates'])->name('get.collected.dates.owner');
            Route::get('/get-daily-transaction-amount', [CashCollectionsController::class, 'getDailyTransactionAmount'])->name('get.transaction.amount.owner');
            Route::resources([
                'security'=> SecurityController::class,
                'spaces'=>SpaceController::class,
                'space_zone'=>OwnerSpaceZoneController::class,
                'parkingimages'=>ParkingImageController::class,
                'rate-card'=>RateCardController::class,
                'vehicle-type'=>VehicleTypeController::class,
                'transaction'=>TransactionsController::class,
                'cash-collection'=>CashCollectionsController::class,
            ]);
        });
        Route::get('/login',[OwnerController::class,'loginView']);
        Route::get('/register',[OwnerController::class,'registerView']);
        Route::post('/login_confirm',[OwnerController::class,'login']);
        Route::post('/register_confirm',[OwnerController::class,'register']);
        
        // Sync routes for web interface
        Route::prefix('setting')->group(function () {
            Route::put('/syncing', 'SettingController@updateSyncSettings')->name('setting.syncing');
            Route::post('/force-sync', 'SettingController@forceSync')->name('setting.force-sync');
            Route::get('/sync-status', 'SettingController@getSyncStatus')->name('setting.sync-status');
            Route::post('/clear-sync-cache', 'SettingController@clearSyncCache')->name('setting.clear-sync-cache');
            Route::post('/test-server-connection', 'SettingController@testServerConnection')->name('setting.test-server-connection');
        });
    });

    // Site Manager - Only Access to Parking Space
    Route::group(['middleware' => ['auth', 'role:Super Admin|Area Manager|Site Manager']], function () {
        Route::resource('parking-spaces', AdminSpaceController::class);
        Route::resource('parking-space-details', ParkingSpaceDetailController::class);
        Route::resource('parkingtypes', ParkingTypeController::class);
        Route::resource('slots', AdminSlotsController::class);
        Route::resource('facilities', 'FacilitiesController');
        Route::resource('vehicle_type', VehicleTypesController::class);
        Route::resource('rate_chart', RateChartController::class);
        Route::get('/zones-by-parking-space/{id}', [RateChartController::class, 'getZonesByParkingSpace']);
        Route::get('zones/{space_id}', [AdminSlotsController::class, 'getZonesByParkingSpace']);
    
        Route::resource('tickets', TicketController::class);
        Route::resource('ticket-categories', TicketCategoryController::class)->except(['show']);
        Route::resource('ticket-priorities', TicketPriorityController::class)->except(['show']);
        Route::resource('ticket-statuses', TicketStatusController::class)->except(['show']);
        Route::post('/tickets/{ticket}/replies', [TicketReplyController::class, 'store'])->name('tickets.replies.store');
    
        Route::resource('equipment', EquipmentController::class);
        Route::resource('maintenance-tasks', MaintenanceTaskController::class);
        Route::resource('maintenance-logs', MaintenanceLogController::class);
        Route::get('reports/maintenance', [MaintenanceReportController::class, 'index'])->name('reports.maintenance.index');
        Route::get('/maintenance/analytics', [MaintenanceAnalyticsController::class, 'index'])->name('maintenance.analytics');
        Route::get('/maintenance/calendar', [MaintenanceCalendarController::class, 'index'])->name('maintenance.calendar');
        Route::get('/maintenance/calendar/events', [MaintenanceCalendarController::class, 'events'])->name('maintenance.calendar.events');
        Route::post('/maintenance-tasks/{task}/reschedule', [MaintenanceTaskController::class, 'reschedule']);
        Route::post('/maintenance-tasks/calendar-create', [MaintenanceTaskController::class, 'calendarCreate'])->name('maintenance-tasks.calendar-create');
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        
        // Sync routes for web interface
        Route::prefix('setting')->group(function () {
            Route::put('/syncing', 'SettingController@updateSyncSettings')->name('setting.syncing');
            Route::post('/force-sync', 'SettingController@forceSync')->name('setting.force-sync');
            Route::get('/sync-status', 'SettingController@getSyncStatus')->name('setting.sync-status');
            Route::post('/clear-sync-cache', 'SettingController@clearSyncCache')->name('setting.clear-sync-cache');
            Route::post('/test-server-connection', 'SettingController@testServerConnection')->name('setting.test-server-connection');
        });

        // Feedback routes
        Route::resource('feedbacks', FeedbackController::class)->except(['create', 'store', 'edit']);
        Route::put('feedbacks/{feedback}/status', [FeedbackController::class, 'updateStatus'])->name('feedback.update-status');
        Route::get('feedback-analytics', [FeedbackController::class, 'analytics'])->name('feedback.analytics');
    });

    // Area Manager - Only Access to Parking Space
    Route::group(['middleware' => ['auth', 'role:Super Admin|Area Manager|Site Manager']], function () {
        Route::resource('parking-spaces', AdminSpaceController::class);
        Route::resource('parking-space-details', ParkingSpaceDetailController::class);
        Route::resource('parkingtypes', ParkingTypeController::class);
        Route::resource('slots', AdminSlotsController::class);
        Route::resource('facilities', 'FacilitiesController');

        Route::resource('tickets', TicketController::class);
        Route::resource('ticket-categories', TicketCategoryController::class)->except(['show']);
        Route::resource('ticket-priorities', TicketPriorityController::class)->except(['show']);
        Route::resource('ticket-statuses', TicketStatusController::class)->except(['show']);
        Route::post('/tickets/{ticket}/replies', [TicketReplyController::class, 'store'])->name('tickets.replies.store');
    
        Route::resource('equipment', EquipmentController::class);
        Route::resource('maintenance-tasks', MaintenanceTaskController::class);
        Route::resource('maintenance-logs', MaintenanceLogController::class);
        Route::get('reports/maintenance', [MaintenanceReportController::class, 'index'])->name('reports.maintenance.index');
        Route::get('/maintenance/analytics', [MaintenanceAnalyticsController::class, 'index'])->name('maintenance.analytics');
        Route::get('/maintenance/calendar', [MaintenanceCalendarController::class, 'index'])->name('maintenance.calendar');
        Route::get('/maintenance/calendar/events', [MaintenanceCalendarController::class, 'events'])->name('maintenance.calendar.events');
        Route::post('/maintenance-tasks/{task}/reschedule', [MaintenanceTaskController::class, 'reschedule']);
        Route::post('/maintenance-tasks/calendar-create', [MaintenanceTaskController::class, 'calendarCreate'])->name('maintenance-tasks.calendar-create');
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    
        // Sync routes for web interface
        Route::prefix('setting')->group(function () {
            Route::put('/syncing', 'SettingController@updateSyncSettings')->name('setting.syncing');
            Route::post('/force-sync', 'SettingController@forceSync')->name('setting.force-sync');
            Route::get('/sync-status', 'SettingController@getSyncStatus')->name('setting.sync-status');
            Route::post('/clear-sync-cache', 'SettingController@clearSyncCache')->name('setting.clear-sync-cache');
            Route::post('/test-server-connection', 'SettingController@testServerConnection')->name('setting.test-server-connection');
        });

        // Feedback Management Routes
        Route::resource('feedbacks', FeedbackController::class)->except(['create', 'store', 'edit']);
        Route::put('feedbacks/{feedback}/status', [FeedbackController::class, 'updateStatus'])->name('feedback.update-status');
        Route::get('feedback-analytics', [FeedbackController::class, 'analytics'])->name('feedback.analytics');
    });

    // Cashier - Only Access to Cash Management
    Route::group(['middleware' => ['auth', 'role:Super Admin|Cashier']], function () {
        Route::resource('cash-management/transactions', TransactionController::class);
        Route::resource('cash-management/cashcollections', CashCollectionController::class);
        Route::get('/get-daily-transaction-amount', [CashCollectionController::class, 'getDailyTransactionAmount'])->name('get.transaction.amount');
        Route::get('/get-collected-dates', [CashCollectionController::class, 'getCollectedDates'])->name('get.collected.dates');
    });

    Route::group(['middleware' => ['auth', 'role:Super Admin|Area Manager|Site Manager|Agent']], function () {
        Route::resource('tickets', TicketController::class);
        Route::resource('ticket-categories', TicketCategoryController::class)->except(['show']);
        Route::resource('ticket-priorities', TicketPriorityController::class)->except(['show']);
        Route::resource('ticket-statuses', TicketStatusController::class)->except(['show']);
        Route::post('/tickets/{ticket}/replies', [TicketReplyController::class, 'store'])->name('tickets.replies.store');
     });

     Route::group(['middleware' => ['auth', 'role:Super Admin|Area Manager|Site Manager|IT Engineer']], function () {  
        Route::resource('maintenance-tasks', MaintenanceTaskController::class);
        Route::resource('maintenance-logs', MaintenanceLogController::class);
        Route::get('reports/maintenance', [MaintenanceReportController::class, 'index'])->name('reports.maintenance.index');
        Route::get('/maintenance/analytics', [MaintenanceAnalyticsController::class, 'index'])->name('maintenance.analytics');
        Route::get('maintenance-tasks/{task}/status-update', [MaintenanceTaskController::class, 'statusUpdateForm'])->name('maintenance-tasks.status.form');
        Route::put('maintenance-tasks/{task}/status-update', [MaintenanceTaskController::class, 'statusUpdate'])->name('maintenance-tasks.status.update');
    });
});

// ------------- Website Routes Starts from Here --------------
// -------  TODO: Paste Website Routes Data Here between start & end
    Route::get('/', [WebsiteController::class, 'dashboard']);
    Route::post('/user_login', [WebsiteController::class, 'userLogin']);
    Route::post('/user_verify', [WebsiteController::class, 'userVerify']);
    Route::post('/user_register', [WebsiteController::class, 'userRegister']);
    Route::post('/resend_mail', [WebsiteController::class, 'resendMail']);
    Route::post('/forgotpassword', [WebsiteController::class, 'userForgotPassword']);
    Route::get('/about_us', [WebsiteController::class, 'getAboutUs']);
    Route::get('/privacy_policy', [WebsiteController::class, 'getPrivacyPolicy']);
    Route::get('/terms_condition', [WebsiteController::class, 'getTermsCondition']);
    Route::get('/faqs', [WebsiteController::class, 'getFaqs']);
    Route::get('/contact_us', [WebsiteController::class, 'getContactUs']);
    Route::post('/contactus_mail', [WebsiteController::class, 'contactusMail']);
    Route::get('/parking_map_list', [WebsiteController::class, 'getParkingMapList']);
    Route::get('/search_query', [WebsiteController::class, 'searchQuery']);
    Route::get('/settings', [WebsiteController::class, 'getSettings']);
    Route::post('/get-membership-plans', [WebsiteController::class, 'getPlans']);
    Route::get('/membership-plans', [WebsiteController::class, 'showMembershipPlans']);
    // Feedback Page Route
    Route::get('/feedback', [WebsiteController::class, 'feedback'])->name('feedback');
    // If you want to keep the feedback form submission separate, add this too:
    Route::post('/feedback', [WebsiteController::class, 'storeFeedback'])->name('feedback.store');
    // If User is logged-in 
    Route::middleware(['auth:appuser'])->group(function () {
        Route::get('/display_parking_booking', [WebsiteController::class, 'getParkingBooking']);
        Route::get('/user_profile', [WebsiteController::class, 'userProfile']);
        Route::post('/update_user_profile', [WebsiteController::class, 'updateUserProfile']);
        Route::post('/update_user_profileimage', [WebsiteController::class, 'updateUserProfileImage']);
        Route::post('/user_change_password', [WebsiteController::class, 'userChangePassword']);
        // User's Vehicle
        Route::get('/user_vehicle', [UserVehiclesController::class, 'getUserVehicle']);
        Route::post('/user_vehicle_store', [UserVehiclesController::class, 'userVehicleStore']);
        Route::post('/user_vehicle_update/{id}', [UserVehiclesController::class, 'userVehicleUpdate']);
        Route::post('/user_vehicle_destroy/{id}', [UserVehiclesController::class, 'userVehicleDestroy']);
        
        Route::get('/user-vehicles/import', [UserVehiclesController::class, 'showUploadForm'])->name('user-vehicles.import.form');
        Route::post('/user-vehicles/import', [UserVehiclesController::class, 'import'])->name('user-vehicles.import');
        // Parking Slot
        Route::get('/parking_space/{id}', [WebsiteController::class, 'getParkingSpaceDetails']);
        Route::any('/parking_slots', [WebsiteController::class, 'getParkingSlots']);
        // Bookings
        Route::post('/calculate_price', [WebsiteController::class, 'calculatePrice']);
        Route::post('/get_available_slots', [WebsiteController::class, 'getAvailableSlots']);
        Route::post('/parkingspace_booking', [WebsiteController::class, 'parkingSpaceBooking']);
        Route::post('/parkingslot_booking', [WebsiteController::class, 'parkingSlotBooking']);
        Route::post('/billing', [WebsiteController::class, 'billing']);
        Route::get('/checkout', [WebsiteController::class, 'getCheckout']);
        Route::get('/order_details/{id}', [WebsiteController::class, 'getOrderDetails']);
        Route::post('/booking_cancel/{id}', [WebsiteController::class, 'bookingCancel']);
        Route::post('/review', [WebsiteController::class, 'review']);
        Route::post('/edit_review', [WebsiteController::class, 'editReview']);
        Route::post('/delete_account', [WebsiteController::class, 'deleteAccount']);
        // Memebership
        Route::get('/membership-summary', [WebsiteController::class, 'planSummary']);
        Route::post('/purchase-membership', [WebsiteController::class, 'purchaseMembership'])->name('purchase-membership');
        Route::get('/membership-success', function () {
            return view('website.membership.success');
        })->name('membership.success');
        Route::get('/razorpay/checkout', [PaymentGatewayController::class, 'razorpayCheckout'])->name('razorpay.checkout');
        Route::get('/stripe/checkout', [PaymentGatewayController::class, 'stripeCheckout'])->name('stripe.checkout');
        Route::get('/paypal/checkout', [PaymentGatewayController::class, 'paypalCheckout'])->name('paypal.checkout');
        Route::get('/my-memberships', [WebsiteController::class, 'getPurchasedMemberships'])->name('membership.list');
        Route::get('/zone/{zoneId}/available-slots', [WebsiteController::class, 'getZoneSlots']);
    
        // Show all tickets (listing)
        Route::get('/support/tickets', [App\Http\Controllers\Website\TicketSupportController::class, 'index'])->name('support.tickets.index');
        
        // Show form to create a ticket
        Route::get('/support/tickets/create', [App\Http\Controllers\Website\TicketSupportController::class, 'create'])->name('support.tickets.create');

        // Store new ticket
        Route::post('/support/tickets', [App\Http\Controllers\Website\TicketSupportController::class, 'store'])->name('support.tickets.store');

        // Show a single ticket (with replies)
        Route::get('/support/tickets/{ticket}', [App\Http\Controllers\Website\TicketSupportController::class, 'show'])->name('support.tickets.show');

        // Store reply to a ticket
        Route::post('/support/tickets/{ticket}/replies', [App\Http\Controllers\Website\TicketReplyController::class, 'store'])->name('support.tickets.replies.store');
    

        Route::delete('/support/tickets/{ticket}', [App\Http\Controllers\Website\TicketSupportController::class, 'destroy'])->name('support.tickets.destroy');
        Route::patch('/support/tickets/{id}/close', [App\Http\Controllers\Website\TicketSupportController::class, 'close'])->name('support.tickets.close');
        Route::patch('/support/tickets/{id}/reopen', [App\Http\Controllers\Website\TicketSupportController::class, 'reopen'])->name('support.tickets.reopen');
    });
    Route::get('/logout', [WebsiteController::class, 'logOut']);
    

// ------------- Website Routes Ends Here --------------

Route::group(['middleware' => ['auth']], function () {
    Route::put('pp/update',[AdminSettingController::class,'updatePP'])->name('pp.update');
});

Route::prefix('parking')->group(function () {
    Route::post('/entry', [EntryGateController::class, 'processEntry']);
    Route::post('/exit', [ExitGateController::class, 'processExit']);
});