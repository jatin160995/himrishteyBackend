<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CastController;
use App\Http\Controllers\AnnualIncomeController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\MaritalStatusController;
use App\Http\Controllers\MotherTongueController;
use App\Http\Controllers\OccupationController;
use App\Http\Controllers\ReligionController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\ProfileRangeController;
use App\Http\Controllers\MembershipTypeController;
use App\Http\Controllers\MembershipPlanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchMemberController;
use App\Http\Controllers\PaymentSearchController;
use App\Http\Controllers\UserActivityLogController;
use App\Http\Controllers\OfferServicesController;
use App\Http\Controllers\UserRatingController;
use App\Http\Controllers\DeleteProfileController;
use App\Http\Controllers\SuccessStoryController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeActivityController;
use App\Http\Controllers\PostController;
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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/clear-cache', function() {
    $exitCode = Artisan::call('optimize:clear');
    // return what you want
});

Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/casts', [CastController::class, 'index'])->name('casts');
    Route::get('/get-casts', [CastController::class, 'get_casts'])->name('get-casts');
    Route::post('/update-cast', [CastController::class, 'update_cast'])->name('update-cast');
    Route::get('/get-religions', [CastController::class,'get_religions'])->name('get-religions');
    Route::get('/getCasts',[CastController::class, 'getCast'])->name('getCasts');

    /********* Annual Income ********/
    Route::get('/annual-incomes', [AnnualIncomeController::class, 'index'])->name('annual-incomes');
    Route::get('/get-annualincomes', [AnnualIncomeController::class, 'get_annualincomes'])->name('get-annualincomes');
    Route::post('/update-annualincome', [AnnualIncomeController::class, 'update_annualincome'])->name('update-annualincome');

    /********* Education **********/
    Route::get('/educations', [EducationController::class, 'index'])->name('educations');
    Route::post('/update-education', [EducationController::class, 'update_education'])->name('update-education');

    /*********Employer *************/
    Route::get('/employers', [EmployerController::class, 'index'])->name('employers');
    Route::post('/update-employer', [EmployerController::class, 'update_employer'])->name('update-employer');

    /**********  Marital Status *************/
    Route::get('/marital-status', [MaritalStatusController::class, 'index'])->name('marital-status');
    Route::post('/update-marital-status', [MaritalStatusController::class, 'update'])->name('update-marital-status');

    /*********** Mother Tongue *************/
    Route::get('/mother-tongues', [MotherTongueController::class, 'index'])->name('mother-tongues');
    Route::post('/update-mother-tongue', [MotherTongueController::class, 'update'])->name('update-mother-tongue');

    /*********** Occupations **************/
    Route::get('/occupations', [OccupationController::class, 'index'])->name('occupations');
    Route::post('/update-occupation', [OccupationController::class, 'update'])->name('update-occupation');

    /*********** Religion **********/
    Route::get('/religions', [ReligionController::class, 'index'])->name('religions');
    Route::post('/update-religion', [ReligionController::class, 'update'])->name('update-religion');

    /**********Countries ***********/
    Route::get('/countries', [CountryController::class, 'index'])->name('countries');
    Route::post('/update-country', [CountryController::class, 'update'])->name('update-country');

    /********** Profile Range ***********/
    Route::get('/profile-ranges', [ProfileRangeController::class, 'index'])->name('profile-ranges');
    Route::post('/update-profile-range', [ProfileRangeController::class, 'update'])->name('update-profile-range');

    /********* Membership Types **********/
    Route::get('/membership-types', [MembershipTypeController::class, 'index'])->name('membership-types');
    Route::post('/update-membership-type', [MembershipTypeController::class, 'update'])->name('update-membership-type');
    Route::post('/store-membership-type', [MembershipTypeController::class, 'store'])->name('store-membership-type');
    Route::delete('/delete-membership-type/{id}', [MembershipTypeController::class, 'destroy'])->name('delete-membership-type');
    Route::get('/get-membership-type/{id}', [MembershipTypeController::class, 'getmembershiptype'])->name('get-membership-types');
    Route::get('/get-membership-types', [MembershipTypeController::class, 'getMembershipTypes'])->name('get-membership-types');

    /********** Membership Plans ***********/
    Route::get('/membership-plans', [MembershipPlanController::class, 'index'])->name('membership-plans');
    Route::post('/store-membership-plan', [MembershipPlanController::class, 'store'])->name('store-membership-plan');
    Route::get('/getplan', [MembershipPlanController::class, 'getplan'])->name('getplan');
    Route::get('/getplans', [MembershipPlanController::class, 'getplans'])->name('getplans');
    Route::delete('/delete-membership-plan/{id}', [MembershipPlanController::class, 'destroy'])->name('delete-membership-plan');

    /*************state city *************/
    Route::get('/state',[CountryController::class,'getstate'])->name('state');
    Route::get('/city',[CountryController::class,'getcity'])->name('city');

    /***************** Pages ****************/
    Route::get('terms-and-conditions',[PageController::class,'terms_and_conditions'])->name('terms-and-conditions');
    Route::get('refund-policy',[PageController::class,'refund_policy'])->name('refund-policy');
    Route::get('privacy-policy',[PageController::class,'privacy_policy'])->name('privacy-policy');
    Route::get('about-us',[PageController::class,'about_us'])->name('about-us');
    Route::post('update-pages',[PageController::class,'update_pages'])->name('update-pages');

    /*********** Members *******************/
    Route::get('/add-member',[MemberController::class,'add_member'])->name('add-member');
    Route::post('/store-member',[MemberController::class,'store'])->name('store-member');
    Route::get('/active-members',[MemberController::class,'active_members'])->name('active-members');
    Route::get('/new-members',[MemberController::class,'new_members'])->name('new-members');
    Route::get('/all-new-members',[MemberController::class,'all_new_members'])->name('all-new-members');
    Route::get('/paid-members',[MemberController::class,'paid_members'])->name('paid-members');
    Route::get('/expired-members',[MemberController::class,'expired_members'])->name('expired-members');
    Route::get('/inactive-members',[MemberController::class,'inactive_members'])->name('inactive-members');
    Route::get('/banned-members',[MemberController::class,'banned_members'])->name('banned-members');
    Route::get('/free-members',[MemberController::class,'free_members'])->name('free-members');
    Route::get('/edit-member/{id}',[MemberController::class,'edit_member'])->name('edit-member');
    Route::post('/update-photo/{id}',[MemberController::class,'update_photo'])->name('update-photo');
    Route::post('/update-idproof/{id}',[MemberController::class,'update_idproof'])->name('update-idproof');
    Route::post('/update-member/{id}',[MemberController::class,'update_member'])->name('update-member');
    Route::get('/misc-member/{id}',[MemberController::class,'misc_member'])->name('misc-member');
    Route::post('/save-misc-member/{id}',[MemberController::class,'store_misc'])->name('save-misc-member');
    Route::get('/view-member/{id}',[MemberController::class,'viewMember'])->name('view-member');
    Route::get('/print-profile/{id}',[MemberController::class,'printMember'])->name('print-profile');
    Route::get('/member-photos/{id}',[MemberController::class,'memberPhotos'])->name('member-photos');
    Route::get('/idproof/{id}',[MemberController::class,'idproof'])->name('idproof');
    Route::get('/delete-member/{id}', [MemberController::class, 'deleteMember']);
    Route::post('/save-remark', [MemberController::class, 'saveRemark'])->name('save-remark');
    Route::post('/assign-staff', [MemberController::class, 'assignStaff'])->name('assign-staff');
    Route::post('/user/photo/{id}', [MemberController::class, 'deletePhoto'])->name('user.photo.delete');
    Route::post('/user/add-gallery-photo/',[MemberController::class,'add_gallery_photo'])->name('add-gallery-photo');
    Route::post('/delete-gallery-photo/{id}', [MemberController::class, 'deleteGalleryPhoto'])->name('delete-gallery-photo');
    Route::get('/photo-approval',[MemberController::class, 'photo_approval'])->name('photo-approval');
    Route::post('/approve-photo', [MemberController::class, 'approvePhoto'])->name('approve-photo');
    Route::post('/disapprove-photo', [MemberController::class, 'disapprovePhoto'])->name('disapprove-photo');
    Route::get('/delete-requests', [MemberController::class, 'getProfileDeleteRequests'])->name('getDeleteRequests'); 
    Route::get('/member-logs/{id}',[MemberController::class,'get_logs'])->name('member-logs');
    Route::get('/staff-viewed-contact',[MemberController::class,'staff_viewed_contact'])->name('staff-viewed-contact');
    Route::get('/hidden-members',[MemberController::class,'hidden_members'])->name('hidden-members');

    /************ Search Members **********/
    Route::get('/search-member',[SearchMemberController::class,'index'])->name('search-member');
    Route::get('/search-member/data',[SearchMemberController::class,'get_members'])->name('search-members-data');
    Route::get('/advance-search',[SearchMemberController::class,'advance_search'])->name('search.advance');
    Route::get('/advance-search-result/data',[SearchMemberController::class,'advance_search_result'])->name('search-result-data');
    Route::get('/member-activities',[SearchMemberController::class,'member_activity'])->name('member-activities');
    Route::get('/member-activities-search/data',[SearchMemberController::class,'member_activity_search'])->name('member-activities-search');
    Route::get('/new-member-activities',[SearchMemberController::class,'new_member_activity'])->name('new-member-activities');
    Route::get('/new-member-activities-search/data',[SearchMemberController::class,'new_member_activity_search'])->name('new-member-activities-search');
    
    /************************ Employee Activity****************************/
    Route::get('/employee-activities',[EmployeeActivityController::class,'index'])->name('employee-activities');
    Route::get('/search-employee-activity/data',[EmployeeActivityController::class,'search_employee_activity'])->name('search-employee-activity');
    Route::get('/employee-member-activities',[EmployeeActivityController::class,'employee_member_log'])->name('employee-member-activities');
    Route::get('/search-employee-member-activity/data',[EmployeeActivityController::class,'employee_members_log_search'])->name('search-employee-member-activity');
    Route::get('/employee-logs',[EmployeeActivityController::class,'employee_logs'])->name('employee-logs');
    Route::get('/search-employee-logs/data',[EmployeeActivityController::class,'search_employee_logs'])->name('search-employee-logs');
    Route::get('/contact-viewed-logs',[EmployeeActivityController::class,'staff_viewed_contact'])->name('contact-viewed-logs');
    Route::get('/search-contact-viewed-logs/data',[EmployeeActivityController::class,'search_staff_viewed_contact'])->name('search-contact-viewed-logs');
    
    /*************Search Payment ***************/
    Route::get('/search-payments',[PaymentSearchController::class,'index'])->name('search-payments');
    Route::get('/members',[PaymentSearchController::class,'get_member'])->name('members');
    Route::get('/searched-member',[PaymentSearchController::class,'searched_member'])->name('searched-member');

    /**************** User Activity Log ****************/
    Route::get('/shortlisted-profiles',[UserActivityLogController::class,'shortlisted'])->name('shortlisted-profiles');
    Route::get('/sent-interests',[UserActivityLogController::class,'sent_interest'])->name('sent-interests');
    Route::get('/received-interests',[UserActivityLogController::class,'received_interest'])->name('received-interests');
    Route::get('/viewed-contacts',[UserActivityLogController::class,'viewed_contacts'])->name('viewed-contacts');
    Route::get('/viewed-profiles',[UserActivityLogController::class,'viewed_profiles'])->name('viewed-profiles');
    Route::get('/wallet-payments',[UserActivityLogController::class,'wallet_payments'])->name('wallet-payments');
    Route::get('/get-useractivity-data',[UserActivityLogController::class,'get_data'])->name('get-useractivity-data');

    /****************Offer and Services **************/
    Route::get('/offers',[OfferServicesController::class,'offers'])->name('offers');
    Route::post('/offer-store',[OfferServicesController::class,'offer_store'])->name('offer-store');
    Route::get('/get-data',[OfferServicesController::class,'get_offer'])->name('get-data');
    Route::get('/offer-delete/{id}', [OfferServicesController::class, 'destroy'])->name('offer-delete');
    Route::get('/services',[OfferServicesController::class,'services'])->name('services');
    Route::post('/service-store',[OfferServicesController::class,'service_store'])->name('service-store');
    Route::get('/get-service',[OfferServicesController::class,'get_service'])->name('get-service');
    Route::get('/service-delete/{id}', [OfferServicesController::class, 'service_delete'])->name('service-delete');
    Route::get('/wallet-offers',[OfferServicesController::class,'wallet_offers'])->name('wallet-offers');
    Route::post('/wallet-offer-store',[OfferServicesController::class,'wallet_offer_store'])->name('wallet-offer-store');
    Route::get('/get-wallet-offer',[OfferServicesController::class,'get_wallet_offer'])->name('get-wallet-offer');
    Route::get('/wallet_offer-delete/{id}', [OfferServicesController::class, 'wallet_offer_delete'])->name('wallet_offer-delete');

    /***************** User Ratings ****************/
    Route::get('/user-ratings',[UserRatingController::class,'index'])->name('user-ratings');

    /******************Delete Profile Request **************/
    Route::get('delete-profile-requests',[DeleteProfileController::class,'index'])->name('delete-profile-requests');
    Route::get('delete-request-action',[DeleteProfileController::class,'action'])->name('delete-request-action');

    /******************Success Stories ***************/
    Route::get('/success-stories',[SuccessStoryController::class,'index'])->name('success-stories');
    Route::post('/success-story-store',[SuccessStoryController::class,'success_story_store'])->name('success-story-store');
    Route::get('/get-story',[SuccessStoryController::class,'get_story'])->name('get-story');
    Route::get('/story-delete/{id}', [SuccessStoryController::class, 'destroy'])->name('story-delete');

    /******************Settings *******************/
    Route::get('/settings',[SettingController::class,'index'])->name('settings');

    /********************Users *********************/
    Route::get('/users',[UserController::class,'index'])->name('users');
    Route::post('/user-store',[UserController::class,'user_store'])->name('user-store');
    Route::get('/get-user',[UserController::class,'get_user'])->name('get-user');
    Route::get('/user-delete/{id}', [UserController::class, 'destroy'])->name('user-delete');

    /************************Employees Data ***********************/
    Route::get('/my-active-members/{slug}',[EmployeeController::class,'active_members'])->name('my-active-members');
    Route::get('/my-new-members/{slug}',[EmployeeController::class,'new_members'])->name('my-new-members');
    
    Route::post('/members/bulk-delete', [MemberController::class, 'bulkDelete'])->name('delete-bulk-member');
    
    /*********************** Blogs ********************************/
    Route::get('/blogs', [PostController::class,'index'])->name('blogs');
    Route::get('/add-blog',[PostController::class, 'create'])->name('add-blog');
    Route::post('store-blog',[PostController::class, 'store'])->name('store-blog');
    
    Route::get('/edit-blog/{post}',[PostController::class,'edit'])->name('edit-blog');
    Route::post('/update-blog/{post}',[PostController::class, 'update'])->name('update-blog');
    
    Route::delete('/delete-blog/{post}', [PostController::class, 'destroy'])->name('delete-blog');

    Route::get('/get-blogs',[PostController::class,'getData'])->name('get-blogs');
});