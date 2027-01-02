<?php

use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Api\Admin\BannerSlideController;
use App\Http\Controllers\Api\Admin\RoleController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\BannerController;
use App\Http\Controllers\Api\Admin\OfferController as AdminOfferController;
use App\Http\Controllers\Api\OfferController;
use App\Http\Controllers\Api\Admin\HomePackageController as AdminHomePackageController;
use App\Http\Controllers\Api\HomePackageController;
use App\Http\Controllers\Api\AchievementController;
use App\Http\Controllers\Api\Admin\AchievementController as AdminAchievementController;
use App\Http\Controllers\Api\OnlineConsultationController;
use App\Http\Controllers\Api\Admin\OnlineConsultationController as AdminOnlineConsultationController;
use App\Http\Controllers\Api\TestimonialController;
use App\Http\Controllers\Api\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\Admin\TeamController as AdminTeamController;
use App\Http\Controllers\Api\Admin\TeamMemberController;
use App\Http\Controllers\Api\Admin\TeamDepartmentController;
use App\Http\Controllers\Api\Admin\TeamValueController;
use App\Http\Controllers\Api\AboutController;
use App\Http\Controllers\Api\Admin\AboutController as AdminAboutController;
use App\Http\Controllers\Api\Admin\AboutStatController;
use App\Http\Controllers\Api\Admin\AboutPointController;
use App\Http\Controllers\Api\Admin\AboutReasonController;
use App\Http\Controllers\Api\SisterPageController;
use App\Http\Controllers\Api\Admin\SisterController;
use App\Http\Controllers\Api\Admin\SisterConcernController;
use App\Http\Controllers\Api\Admin\SisterStatController;
use App\Http\Controllers\Api\Admin\SisterJourneyStepController;
use App\Http\Controllers\Api\Admin\SisterValueController;
use App\Http\Controllers\Api\GalleryPageController;
use App\Http\Controllers\Api\Admin\GalleryController;
use App\Http\Controllers\Api\Admin\GalleryCategoryController;
use App\Http\Controllers\Api\Admin\GalleryPhotoController;
use App\Http\Controllers\Api\AccommodationPageController;
use App\Http\Controllers\Api\Admin\AccommodationController;
use App\Http\Controllers\Api\Admin\AccommodationItemController;
use App\Http\Controllers\Api\Admin\AccommodationBookingController;
use App\Http\Controllers\Api\FaqPageController;
use App\Http\Controllers\Api\Admin\FaqController;
use App\Http\Controllers\Api\Admin\FaqCategoryController;
use App\Http\Controllers\Api\Admin\FaqQuestionController;
use App\Http\Controllers\Api\ConsultationPageController;
use App\Http\Controllers\Api\Admin\ConsultationController;
use App\Http\Controllers\Api\Admin\ConsultationItemController;
use App\Http\Controllers\Api\Admin\ConsultationLeadController;
use App\Http\Controllers\Api\DoctorAppointmentPageController;
use App\Http\Controllers\Api\Admin\DoctorAppointmentController;
use App\Http\Controllers\Api\TelePageController;
use App\Http\Controllers\Api\Admin\TeleController;
use App\Http\Controllers\Api\Admin\TeleItemController;
use App\Http\Controllers\Api\Admin\DoctorAppointmentRequestController;
use App\Http\Controllers\Api\AirAmbulancePageController;
use App\Http\Controllers\Api\Admin\AirAmbulanceController;
use App\Http\Controllers\Api\Admin\AirItemController;
use App\Http\Controllers\Api\Admin\AirRequestController;
use App\Http\Controllers\Api\MedicinePageController;
use App\Http\Controllers\Api\Admin\MedicineController;
use App\Http\Controllers\Api\Admin\MedicineItemController;
use App\Http\Controllers\Api\Admin\MedicineRequestController;
use App\Http\Controllers\Api\ContactPageController;
use App\Http\Controllers\Api\Admin\ContactController;
use App\Http\Controllers\Api\Admin\ContactPerkController;
use App\Http\Controllers\Api\CareerPageController;
use App\Http\Controllers\Api\Admin\CareerController;
use App\Http\Controllers\Api\Admin\CareerJobController;
use App\Http\Controllers\Api\Admin\CareerApplicationController;
use App\Http\Controllers\Api\Admin\ContactMessageController;
use App\Http\Controllers\Api\MedicalVisaPageController;
use App\Http\Controllers\Api\Admin\MedicalVisaController;
use App\Http\Controllers\Api\Admin\MedicalVisaItemController;
use App\Http\Controllers\Api\AirTicketPageController;
use App\Http\Controllers\Api\Admin\AirTicketController;
use App\Http\Controllers\Api\Admin\AirTicketItemController;
use App\Http\Controllers\Api\Admin\AirTicketRequestController;
use App\Http\Controllers\Api\EventPageController;
use App\Http\Controllers\Api\Admin\EventController;
use App\Http\Controllers\Api\HospitalPageController;
use App\Http\Controllers\Api\Admin\HospitalController;
use App\Http\Controllers\Api\Admin\ProfileController;
use App\Http\Controllers\Api\Admin\SettingController;
use App\Http\Controllers\Api\SettingPageController;
use App\Http\Controllers\Api\PickDropBookingController;
use App\Http\Controllers\Api\Admin\PickDropBookingController as AdminPickDropBookingController;

use App\Http\Controllers\Api\PickDropPageController;

use App\Http\Controllers\Api\Admin\PickDropPageController as AdminPickDropPageController;
use App\Http\Controllers\Api\TreatmentPlanContentController;

use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\PackageQueryController;
use App\Http\Controllers\Api\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Api\Admin\PackageQueryController as AdminPackageQueryController;
use App\Http\Controllers\Api\TreatmentPlanController;
use App\Http\Controllers\Api\TransportBookingController;
use App\Http\Controllers\Api\TransportContentController;
use App\Http\Controllers\Api\InterpreterBookingController;
use App\Http\Controllers\Api\InterpreterContentController;
use App\Http\Controllers\Api\LocalGuideBookingController;
use App\Http\Controllers\Api\LocalGuideContentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| WEBSITE (public, login lage na)
|--------------------------------------------------------------------------
*/

Route::get('banner', [BannerController::class, 'show']);
Route::get('offers', [OfferController::class, 'index']);
Route::get('achievements', [AchievementController::class, 'index']);
Route::get('home-packages', [HomePackageController::class, 'index']);
Route::get('online-consultation', [OnlineConsultationController::class, 'show']);
Route::get('testimonials', [TestimonialController::class, 'index']);
Route::get('about', [AboutController::class, 'index']);
Route::get('team', [TeamController::class, 'index']);
Route::get('sister-concerns', [SisterPageController::class, 'index']);
Route::get('gallery', [GalleryPageController::class, 'index']);
Route::get('medical-accommodation', [AccommodationPageController::class, 'index']);
Route::post('medical-accommodation/requests', [AccommodationPageController::class, 'storeBooking'])->middleware('throttle:5,1');
Route::get('faq', [FaqPageController::class, 'index']);
/* ---------- MEDICAL CONSULTATION (website) ---------- */
Route::get('medical-consultation', [ConsultationPageController::class, 'index']);
Route::post('medical-consultation/requests', [ConsultationPageController::class, 'storeRequest'])->middleware('throttle:5,1');
Route::get('doctor-appointment', [DoctorAppointmentPageController::class, 'index']);
Route::post('doctor-appointment/requests', [DoctorAppointmentPageController::class, 'storeRequest'])->middleware('throttle:5,1');
Route::get('air-ambulance', [AirAmbulancePageController::class, 'index']);
Route::post('air-ambulance/requests', [AirAmbulancePageController::class, 'storeRequest'])->middleware('throttle:5,1');
Route::get('medicine', [MedicinePageController::class, 'index']);
Route::post('medicine/requests', [MedicinePageController::class, 'storeRequest'])->middleware('throttle:5,1');
Route::get('tele-consultation', [TelePageController::class, 'index']);
Route::get('contact', [ContactPageController::class, 'index']);
Route::get('career', [CareerPageController::class, 'index']);
Route::get('medical-visa', [MedicalVisaPageController::class, 'index']);
Route::get('career/jobs/{id}', [CareerPageController::class, 'show'])->whereNumber('id');
Route::post('career/applications', [CareerPageController::class, 'storeApplication'])->middleware('throttle:5,1');
Route::post('contact/messages', [ContactPageController::class, 'storeMessage'])->middleware('throttle:5,1');
Route::get('air-ticket', [AirTicketPageController::class, 'index']);
Route::post('air-ticket/requests', [AirTicketPageController::class, 'store'])->middleware('throttle:5,1');
Route::get('events', [EventPageController::class, 'index']);
Route::get('hospitals', [HospitalPageController::class, 'index']);
Route::get('hospitals/{slug}', [HospitalPageController::class, 'show'])->where('slug', '[a-z0-9-]+');
Route::get('settings', [SettingPageController::class, 'index']);
Route::post('pick-drop/bookings', [PickDropBookingController::class, 'store'])->middleware('throttle:5,1');
Route::get('pick-drop', [PickDropPageController::class, 'index']);

Route::get('packages', [PackageController::class, 'index']);
Route::post('package-queries', [PackageQueryController::class, 'store'])->middleware('throttle:5,1');
Route::post('/treatment-plans', [TreatmentPlanController::class, 'store']);
Route::get('/treatment-plan/content', [TreatmentPlanContentController::class, 'content']);

/* ---------- TRANSPORT (website) ---------- */
Route::get('transport/content', [TransportContentController::class, 'content']);
Route::post('transport-bookings', [TransportBookingController::class, 'store'])->middleware('throttle:5,1');
Route::get('interpreter/content', [InterpreterContentController::class, 'content']);
Route::post('interpreter-bookings', [InterpreterBookingController::class, 'store'])->middleware('throttle:5,1');
Route::get('local-guide/content', [LocalGuideContentController::class, 'content']);
Route::post('local-guide-bookings', [LocalGuideBookingController::class, 'store'])->middleware('throttle:5,1');

/*
|--------------------------------------------------------------------------
| ADMIN API  (prefix: /api/admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {

    // Login: 1 minute e 5 bar er beshi chesta korle 429
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:admin-login');

    // ===== Ei group er bhitore shob route e login (token) lage =====
    Route::middleware(['auth:sanctum', 'active'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);

        // Users & Roles: "users" permission
        Route::middleware('permission:users')->group(function () {
            Route::apiResource('users', UserController::class);
            Route::apiResource('roles', RoleController::class);
        });

        // Home > Banner: "home" permission
        Route::middleware('permission:home')->prefix('banner')->group(function () {
            Route::get('/', [AdminBannerController::class, 'show']);
            Route::put('settings', [AdminBannerController::class, 'updateSettings']);
            Route::post('slides/reorder', [BannerSlideController::class, 'reorder']);
            Route::post('slides', [BannerSlideController::class, 'store']);
            Route::put('slides/{slide}', [BannerSlideController::class, 'update']);
            Route::delete('slides/{slide}', [BannerSlideController::class, 'destroy']);
        });



        Route::middleware('permission:home')->prefix('offers')->group(function () {
            Route::get('/', [AdminOfferController::class, 'index']);
            Route::put('settings', [AdminOfferController::class, 'updateSettings']);
            // reorder age, karon {offer} er sathe gulie na jay
            Route::post('reorder', [AdminOfferController::class, 'reorder']);
            Route::post('/', [AdminOfferController::class, 'store']);
            Route::put('{offer}', [AdminOfferController::class, 'update'])->whereNumber('offer');
            Route::delete('{offer}', [AdminOfferController::class, 'destroy'])->whereNumber('offer');
        });



        Route::middleware('permission:home')->prefix('home-packages')->group(function () {
            Route::get('/', [AdminHomePackageController::class, 'index']);
            Route::put('settings', [AdminHomePackageController::class, 'updateSettings']);
            // reorder age, karon {package} er sathe gulie na jay
            Route::post('reorder', [AdminHomePackageController::class, 'reorder']);
            Route::post('/', [AdminHomePackageController::class, 'store']);
            Route::put('{package}', [AdminHomePackageController::class, 'update'])->whereNumber('package');
            Route::delete('{package}', [AdminHomePackageController::class, 'destroy'])->whereNumber('package');
        });



        Route::middleware('permission:home')->prefix('achievements')->group(function () {
            Route::get('/', [AdminAchievementController::class, 'index']);
            Route::put('settings', [AdminAchievementController::class, 'updateSettings']);

            // reorder age, karon {achievement} er sathe gulie na jay
            Route::post('reorder', [AdminAchievementController::class, 'reorder']);
            Route::post('/', [AdminAchievementController::class, 'store']);
            Route::put('{achievement}', [AdminAchievementController::class, 'update'])->whereNumber('achievement');
            Route::delete('{achievement}', [AdminAchievementController::class, 'destroy'])->whereNumber('achievement');
        });




        Route::middleware('permission:home')->prefix('online-consultation')->group(function () {
            Route::get('/', [AdminOnlineConsultationController::class, 'show']);
            Route::put('/', [AdminOnlineConsultationController::class, 'update']);
        });



        Route::middleware('permission:home')->prefix('testimonials')->group(function () {
            Route::get('/', [AdminTestimonialController::class, 'index']);
            Route::put('settings', [AdminTestimonialController::class, 'updateSettings']);
            Route::post('reorder', [AdminTestimonialController::class, 'reorder']);
            Route::post('/', [AdminTestimonialController::class, 'store']);
            Route::put('{testimonial}', [AdminTestimonialController::class, 'update'])->whereNumber('testimonial');
            Route::delete('{testimonial}', [AdminTestimonialController::class, 'destroy'])->whereNumber('testimonial');
        });



        Route::middleware('permission:company')->prefix('team')->group(function () {
            Route::get('/', [AdminTeamController::class, 'index']);
            Route::put('settings', [AdminTeamController::class, 'updateSettings']);

            Route::post('members/reorder', [TeamMemberController::class, 'reorder']);
            Route::post('members', [TeamMemberController::class, 'store']);
            Route::put('members/{member}', [TeamMemberController::class, 'update'])->whereNumber('member');
            Route::delete('members/{member}', [TeamMemberController::class, 'destroy'])->whereNumber('member');

            Route::post('departments/reorder', [TeamDepartmentController::class, 'reorder']);
            Route::post('departments', [TeamDepartmentController::class, 'store']);
            Route::put('departments/{department}', [TeamDepartmentController::class, 'update'])->whereNumber('department');
            Route::delete('departments/{department}', [TeamDepartmentController::class, 'destroy'])->whereNumber('department');

            Route::post('values/reorder', [TeamValueController::class, 'reorder']);
            Route::post('values', [TeamValueController::class, 'store']);
            Route::put('values/{value}', [TeamValueController::class, 'update'])->whereNumber('value');
            Route::delete('values/{value}', [TeamValueController::class, 'destroy'])->whereNumber('value');
        });



        Route::middleware('permission:company')->prefix('about')->group(function () {
            Route::get('/', [AdminAboutController::class, 'index']);
            Route::put('settings', [AdminAboutController::class, 'updateSettings']);

            Route::post('stats/reorder', [AboutStatController::class, 'reorder']);
            Route::post('stats', [AboutStatController::class, 'store']);
            Route::put('stats/{stat}', [AboutStatController::class, 'update'])->whereNumber('stat');
            Route::delete('stats/{stat}', [AboutStatController::class, 'destroy'])->whereNumber('stat');

            Route::post('points/reorder', [AboutPointController::class, 'reorder']);
            Route::post('points', [AboutPointController::class, 'store']);
            Route::put('points/{point}', [AboutPointController::class, 'update'])->whereNumber('point');
            Route::delete('points/{point}', [AboutPointController::class, 'destroy'])->whereNumber('point');

            Route::post('reasons/reorder', [AboutReasonController::class, 'reorder']);
            Route::post('reasons', [AboutReasonController::class, 'store']);
            Route::put('reasons/{reason}', [AboutReasonController::class, 'update'])->whereNumber('reason');
            Route::delete('reasons/{reason}', [AboutReasonController::class, 'destroy'])->whereNumber('reason');
        });


        Route::middleware('permission:company')->prefix('sister-concerns')->group(function () {
            Route::get('/', [SisterController::class, 'index']);
            Route::put('settings', [SisterController::class, 'updateSettings']);

            Route::post('companies/reorder', [SisterConcernController::class, 'reorder']);
            Route::post('companies', [SisterConcernController::class, 'store']);
            Route::put('companies/{concern}', [SisterConcernController::class, 'update'])->whereNumber('concern');
            Route::delete('companies/{concern}', [SisterConcernController::class, 'destroy'])->whereNumber('concern');

            Route::post('stats/reorder', [SisterStatController::class, 'reorder']);
            Route::post('stats', [SisterStatController::class, 'store']);
            Route::put('stats/{stat}', [SisterStatController::class, 'update'])->whereNumber('stat');
            Route::delete('stats/{stat}', [SisterStatController::class, 'destroy'])->whereNumber('stat');

            Route::post('journey/reorder', [SisterJourneyStepController::class, 'reorder']);
            Route::post('journey', [SisterJourneyStepController::class, 'store']);
            Route::put('journey/{step}', [SisterJourneyStepController::class, 'update'])->whereNumber('step');
            Route::delete('journey/{step}', [SisterJourneyStepController::class, 'destroy'])->whereNumber('step');

            Route::post('values/reorder', [SisterValueController::class, 'reorder']);
            Route::post('values', [SisterValueController::class, 'store']);
            Route::put('values/{value}', [SisterValueController::class, 'update'])->whereNumber('value');
            Route::delete('values/{value}', [SisterValueController::class, 'destroy'])->whereNumber('value');
        });


        Route::middleware('permission:media')->prefix('gallery')->group(function () {
            Route::get('/', [GalleryController::class, 'index']);
            Route::put('settings', [GalleryController::class, 'updateSettings']);

            Route::post('categories/reorder', [GalleryCategoryController::class, 'reorder']);
            Route::post('categories', [GalleryCategoryController::class, 'store']);
            Route::put('categories/{category}', [GalleryCategoryController::class, 'update'])->whereNumber('category');
            Route::delete('categories/{category}', [GalleryCategoryController::class, 'destroy'])->whereNumber('category');

            Route::post('photos/reorder', [GalleryPhotoController::class, 'reorder']);
            Route::post('photos/batch', [GalleryPhotoController::class, 'batch']);
            Route::post('photos', [GalleryPhotoController::class, 'store']);
            Route::put('photos/{photo}', [GalleryPhotoController::class, 'update'])->whereNumber('photo');
            Route::delete('photos/{photo}', [GalleryPhotoController::class, 'destroy'])->whereNumber('photo');
        });


        Route::middleware('permission:medical_services')->prefix('medical-accommodation')->group(function () {
            Route::get('/', [AccommodationController::class, 'index']);
            Route::put('settings', [AccommodationController::class, 'updateSettings']);

            Route::get('bookings', [AccommodationBookingController::class, 'index']);
            Route::put('bookings/{booking}', [AccommodationBookingController::class, 'update'])->whereNumber('booking');
            Route::delete('bookings/{booking}', [AccommodationBookingController::class, 'destroy'])->whereNumber('booking');

            $lists = ['stays', 'features', 'faqs'];
            Route::post('{list}/reorder', [AccommodationItemController::class, 'reorder'])->whereIn('list', $lists);
            Route::post('{list}', [AccommodationItemController::class, 'store'])->whereIn('list', $lists);
            Route::put('{list}/{id}', [AccommodationItemController::class, 'update'])->whereIn('list', $lists)->whereNumber('id');
            Route::delete('{list}/{id}', [AccommodationItemController::class, 'destroy'])->whereIn('list', $lists)->whereNumber('id');
        });


        Route::middleware('permission:home')->prefix('faq')->group(function () {
            Route::get('/', [FaqController::class, 'index']);
            Route::put('settings', [FaqController::class, 'updateSettings']);

            Route::post('categories/reorder', [FaqCategoryController::class, 'reorder']);
            Route::post('categories', [FaqCategoryController::class, 'store']);
            Route::put('categories/{id}', [FaqCategoryController::class, 'update'])->whereNumber('id');
            Route::delete('categories/{id}', [FaqCategoryController::class, 'destroy'])->whereNumber('id');

            Route::post('questions/reorder', [FaqQuestionController::class, 'reorder']);
            Route::post('questions', [FaqQuestionController::class, 'store']);
            Route::put('questions/{id}', [FaqQuestionController::class, 'update'])->whereNumber('id');
            Route::delete('questions/{id}', [FaqQuestionController::class, 'destroy'])->whereNumber('id');
        });


        /* ---------- MEDICAL CONSULTATION (admin) ---------- */
        Route::middleware('permission:medical_services')->prefix('medical-consultation')->group(function () {
            Route::get('/', [ConsultationController::class, 'index']);
            Route::put('settings', [ConsultationController::class, 'updateSettings']);

            Route::get('requests', [ConsultationLeadController::class, 'index']);
            Route::get('requests/export', [ConsultationLeadController::class, 'export']);
            Route::put('requests/{lead}', [ConsultationLeadController::class, 'update'])->whereNumber('lead');
            Route::delete('requests/{lead}', [ConsultationLeadController::class, 'destroy'])->whereNumber('lead');

            $lists = ['highlights', 'offers', 'faqs'];
            Route::post('{list}/reorder', [ConsultationItemController::class, 'reorder'])->whereIn('list', $lists);
            Route::post('{list}', [ConsultationItemController::class, 'store'])->whereIn('list', $lists);
            Route::put('{list}/{id}', [ConsultationItemController::class, 'update'])->whereIn('list', $lists)->whereNumber('id');
            Route::delete('{list}/{id}', [ConsultationItemController::class, 'destroy'])->whereIn('list', $lists)->whereNumber('id');
        });


        Route::middleware('permission:medical_services')->prefix('doctor-appointment')->group(function () {
            Route::get('/', [DoctorAppointmentController::class, 'index']);
            Route::put('settings', [DoctorAppointmentController::class, 'updateSettings']);

            Route::get('requests', [DoctorAppointmentRequestController::class, 'index']);
            Route::get('requests/export', [DoctorAppointmentRequestController::class, 'export']);
            Route::put('requests/{appointment}', [DoctorAppointmentRequestController::class, 'update'])->whereNumber('appointment');
            Route::delete('requests/{appointment}', [DoctorAppointmentRequestController::class, 'destroy'])->whereNumber('appointment');
        });



        // 3) Admin group er VITORE (jekhane medical-consultation / doctor-appointment admin routes ache):
        Route::middleware('permission:medical_services')->prefix('tele-consultation')->group(function () {
            Route::get('/', [TeleController::class, 'index']);
            Route::put('settings', [TeleController::class, 'updateSettings']);

            $teleLists = ['highlights', 'steps', 'notices'];
            Route::post('{list}/reorder', [TeleItemController::class, 'reorder'])->whereIn('list', $teleLists);
            Route::post('{list}', [TeleItemController::class, 'store'])->whereIn('list', $teleLists);
            Route::put('{list}/{id}', [TeleItemController::class, 'update'])->whereIn('list', $teleLists)->whereNumber('id');
            Route::delete('{list}/{id}', [TeleItemController::class, 'destroy'])->whereIn('list', $teleLists)->whereNumber('id');
        });


        Route::middleware('permission:medical_services')->prefix('air-ambulance')->group(function () {
            Route::get('/', [AirAmbulanceController::class, 'index']);
            Route::put('settings', [AirAmbulanceController::class, 'updateSettings']);

            // Website theke asha request ("requests" age, karon niche {list} ache)
            Route::get('requests', [AirRequestController::class, 'index']);
            Route::get('requests/export', [AirRequestController::class, 'export']);
            Route::put('requests/{airRequest}', [AirRequestController::class, 'update'])->whereNumber('airRequest');
            Route::delete('requests/{airRequest}', [AirRequestController::class, 'destroy'])->whereNumber('airRequest');

            $airLists = ['services', 'benefits', 'steps'];
            Route::post('{list}/reorder', [AirItemController::class, 'reorder'])->whereIn('list', $airLists);
            Route::post('{list}', [AirItemController::class, 'store'])->whereIn('list', $airLists);
            Route::put('{list}/{id}', [AirItemController::class, 'update'])->whereIn('list', $airLists)->whereNumber('id');
            Route::delete('{list}/{id}', [AirItemController::class, 'destroy'])->whereIn('list', $airLists)->whereNumber('id');
        });



        Route::get('medicine/prescription/{medicineRequest}/{index}', [MedicineRequestController::class, 'showFile'])
            ->whereNumber('medicineRequest')->whereNumber('index')
            ->middleware('signed')->name('medicine.prescription');

        // 3) ADMIN — admin group er VITORE (jekhane air-ambulance admin routes ache):
        Route::middleware('permission:medical_services')->prefix('medicine')->group(function () {
            Route::get('/', [MedicineController::class, 'index']);
            Route::put('settings', [MedicineController::class, 'updateSettings']);

            // Website theke asha request ("requests" age, karon niche {list} ache)
            Route::get('requests', [MedicineRequestController::class, 'index']);
            Route::get('requests/export', [MedicineRequestController::class, 'export']);
            Route::get('requests/{medicineRequest}/files/{index}/link', [MedicineRequestController::class, 'fileLink'])->whereNumber('medicineRequest')->whereNumber('index');
            Route::put('requests/{medicineRequest}', [MedicineRequestController::class, 'update'])->whereNumber('medicineRequest');
            Route::delete('requests/{medicineRequest}', [MedicineRequestController::class, 'destroy'])->whereNumber('medicineRequest');

            $medLists = ['pillars', 'steps', 'categories'];
            Route::post('{list}/reorder', [MedicineItemController::class, 'reorder'])->whereIn('list', $medLists);
            Route::post('{list}', [MedicineItemController::class, 'store'])->whereIn('list', $medLists);
            Route::put('{list}/{id}', [MedicineItemController::class, 'update'])->whereIn('list', $medLists)->whereNumber('id');
            Route::delete('{list}/{id}', [MedicineItemController::class, 'destroy'])->whereIn('list', $medLists)->whereNumber('id');
        });



        Route::middleware('permission:contact_page')->prefix('contact-page')->group(function () {
            Route::get('/', [ContactController::class, 'index']);
            Route::put('settings', [ContactController::class, 'updateSettings']);

            Route::get('messages', [ContactMessageController::class, 'index']);
            Route::get('messages/export', [ContactMessageController::class, 'export']);
            Route::put('messages/{contactMessage}', [ContactMessageController::class, 'update'])->whereNumber('contactMessage');
            Route::delete('messages/{contactMessage}', [ContactMessageController::class, 'destroy'])->whereNumber('contactMessage');

            Route::post('perks/reorder', [ContactPerkController::class, 'reorder']);
            Route::post('perks', [ContactPerkController::class, 'store']);
            Route::put('perks/{id}', [ContactPerkController::class, 'update'])->whereNumber('id');
            Route::delete('perks/{id}', [ContactPerkController::class, 'destroy'])->whereNumber('id');
        });


        Route::middleware('permission:career')->prefix('career')->group(function () {
            Route::get('/', [CareerController::class, 'index']);
            Route::put('settings', [CareerController::class, 'updateSettings']);

            Route::post('jobs/reorder', [CareerJobController::class, 'reorder']);
            Route::post('jobs', [CareerJobController::class, 'store']);
            Route::put('jobs/{id}', [CareerJobController::class, 'update'])->whereNumber('id');
            Route::delete('jobs/{id}', [CareerJobController::class, 'destroy'])->whereNumber('id');

            Route::get('applications', [CareerApplicationController::class, 'index']);
            Route::get('applications/export', [CareerApplicationController::class, 'export']);
            Route::get('applications/{careerApplication}/cv', [CareerApplicationController::class, 'cv'])->whereNumber('careerApplication');
            Route::put('applications/{careerApplication}', [CareerApplicationController::class, 'update'])->whereNumber('careerApplication');
            Route::delete('applications/{careerApplication}', [CareerApplicationController::class, 'destroy'])->whereNumber('careerApplication');
        });



        Route::middleware('permission:non_medical_services')->prefix('medical-visa')->group(function () {
            Route::get('/', [MedicalVisaController::class, 'index']);
            Route::put('settings', [MedicalVisaController::class, 'updateSettings']);

            // {type} = countries | services | steps
            Route::post('{type}/reorder', [MedicalVisaItemController::class, 'reorder'])->whereIn('type', ['countries', 'services', 'steps']);
            Route::post('{type}', [MedicalVisaItemController::class, 'store'])->whereIn('type', ['countries', 'services', 'steps']);
            Route::put('{type}/{id}', [MedicalVisaItemController::class, 'update'])->whereIn('type', ['countries', 'services', 'steps'])->whereNumber('id');
            Route::delete('{type}/{id}', [MedicalVisaItemController::class, 'destroy'])->whereIn('type', ['countries', 'services', 'steps'])->whereNumber('id');
        });


        Route::middleware('permission:non_medical_services')->prefix('air-ticket')->group(function () {
            Route::get('/', [AirTicketController::class, 'index']);
            Route::put('settings', [AirTicketController::class, 'updateSettings']);

            // website theke asha flight request
            Route::get('requests', [AirTicketRequestController::class, 'index']);
            Route::put('requests/{id}', [AirTicketRequestController::class, 'update'])->whereNumber('id');
            Route::delete('requests/{id}', [AirTicketRequestController::class, 'destroy'])->whereNumber('id');

            // {type} = routes | steps
            Route::post('{type}/reorder', [AirTicketItemController::class, 'reorder'])->whereIn('type', ['routes', 'steps']);
            Route::post('{type}', [AirTicketItemController::class, 'store'])->whereIn('type', ['routes', 'steps']);
            Route::put('{type}/{id}', [AirTicketItemController::class, 'update'])->whereIn('type', ['routes', 'steps'])->whereNumber('id');
            Route::delete('{type}/{id}', [AirTicketItemController::class, 'destroy'])->whereIn('type', ['routes', 'steps'])->whereNumber('id');
        });


        /* ---------- TRANSPORT (admin) ---------- */
        Route::middleware('permission:non_medical_services')->group(function () {
            // ---- Transport content ----
            Route::get('transport', [TransportContentController::class, 'adminIndex']);
            Route::put('transport/settings', [TransportContentController::class, 'saveSettings']);
            Route::post('transport/{type}/reorder', [TransportContentController::class, 'reorder']);
            Route::post('transport/{type}', [TransportContentController::class, 'store']);
            Route::put('transport/{type}/{id}', [TransportContentController::class, 'update'])->whereNumber('id');
            Route::delete('transport/{type}/{id}', [TransportContentController::class, 'destroy'])->whereNumber('id');

            // ---- Transport bookings ----
            Route::get('transport-bookings', [TransportBookingController::class, 'index']);
            Route::get('transport-bookings/{transportBooking}', [TransportBookingController::class, 'show'])->whereNumber('transportBooking');
            Route::put('transport-bookings/{transportBooking}', [TransportBookingController::class, 'update'])->whereNumber('transportBooking');
            Route::delete('transport-bookings/{transportBooking}', [TransportBookingController::class, 'destroy'])->whereNumber('transportBooking');
        });


        Route::middleware('permission:media')->prefix('events')->group(function () {
            Route::get('/', [EventController::class, 'index']);
            Route::post('/', [EventController::class, 'store']);
            Route::put('{event}', [EventController::class, 'update'])->whereNumber('event');
            Route::delete('{event}', [EventController::class, 'destroy'])->whereNumber('event');
        });

        Route::middleware('permission:hospitals')->prefix('hospitals')->group(function () {
            Route::get('/', [HospitalController::class, 'index']);
            Route::post('/', [HospitalController::class, 'store']);
            Route::put('{hospital}', [HospitalController::class, 'update'])->whereNumber('hospital');
            Route::delete('{hospital}', [HospitalController::class, 'destroy'])->whereNumber('hospital');
        });

        Route::get('profile', [ProfileController::class, 'show']);
        Route::put('profile', [ProfileController::class, 'update']);
        Route::put('profile/password', [ProfileController::class, 'password']);

        // Settings: shudhu 'settings' permission
        Route::middleware('permission:settings')->prefix('settings')->group(function () {
            Route::get('/', [SettingController::class, 'index']);
            Route::put('/', [SettingController::class, 'update']);
        });



        Route::middleware('permission:non_medical_services')->prefix('pick-drop')->group(function () {
            // Page er lekha
            Route::get('page', [AdminPickDropPageController::class, 'show']);
            Route::put('page', [AdminPickDropPageController::class, 'update']);
            Route::get('bookings', [AdminPickDropBookingController::class, 'index']);
            Route::get('bookings/export', [AdminPickDropBookingController::class, 'export']);
            Route::put('bookings/{id}', [AdminPickDropBookingController::class, 'update'])->whereNumber('id');
            Route::delete('bookings/{id}', [AdminPickDropBookingController::class, 'destroy'])->whereNumber('id');
        });



        Route::middleware('permission:non_medical_services')->prefix('packages')->group(function () {
            Route::get('/', [AdminPackageController::class, 'index']);
            // reorder age, karon niche {id} ache
            Route::post('reorder', [AdminPackageController::class, 'reorder']);
            Route::post('/', [AdminPackageController::class, 'store']);
            Route::put('{id}', [AdminPackageController::class, 'update'])->whereNumber('id');
            Route::delete('{id}', [AdminPackageController::class, 'destroy'])->whereNumber('id');
        });

        Route::middleware('permission:non_medical_services')->prefix('package-queries')->group(function () {
            Route::get('/', [AdminPackageQueryController::class, 'index']);
            Route::get('export', [AdminPackageQueryController::class, 'export']);
            Route::put('{id}', [AdminPackageQueryController::class, 'update'])->whereNumber('id');
            Route::delete('{id}', [AdminPackageQueryController::class, 'destroy'])->whereNumber('id');
        });


        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/treatment-plans', [TreatmentPlanController::class, 'index']);
            Route::get('/treatment-plans/{treatmentPlan}', [TreatmentPlanController::class, 'show']);
            Route::put('/treatment-plans/{treatmentPlan}', [TreatmentPlanController::class, 'update']);
            Route::delete('/treatment-plans/{treatmentPlan}', [TreatmentPlanController::class, 'destroy']);
            Route::get('/treatment-plan', [TreatmentPlanContentController::class, 'adminIndex']);
            Route::put('/treatment-plan/settings', [TreatmentPlanContentController::class, 'saveSettings']);
            Route::post('/treatment-plan/{type}/reorder', [TreatmentPlanContentController::class, 'reorder']);
            Route::post('/treatment-plan/{type}', [TreatmentPlanContentController::class, 'store']);
            Route::put('/treatment-plan/{type}/{id}', [TreatmentPlanContentController::class, 'update']);
            Route::delete('/treatment-plan/{type}/{id}', [TreatmentPlanContentController::class, 'destroy']);
        });


        /* ---------- INTERPRETER (admin) ---------- */
        Route::middleware('permission:non_medical_services')->group(function () {
            // content
            Route::get('interpreter', [InterpreterContentController::class, 'adminIndex']);
            Route::put('interpreter/settings', [InterpreterContentController::class, 'saveSettings']);
            Route::post('interpreter/{type}/reorder', [InterpreterContentController::class, 'reorder']);
            Route::post('interpreter/{type}', [InterpreterContentController::class, 'store']);
            Route::put('interpreter/{type}/{id}', [InterpreterContentController::class, 'update'])->whereNumber('id');
            Route::delete('interpreter/{type}/{id}', [InterpreterContentController::class, 'destroy'])->whereNumber('id');

            // bookings
            Route::get('interpreter-bookings', [InterpreterBookingController::class, 'index']);
            Route::get('interpreter-bookings/{interpreterBooking}', [InterpreterBookingController::class, 'show'])->whereNumber('interpreterBooking');
            Route::put('interpreter-bookings/{interpreterBooking}', [InterpreterBookingController::class, 'update'])->whereNumber('interpreterBooking');
            Route::delete('interpreter-bookings/{interpreterBooking}', [InterpreterBookingController::class, 'destroy'])->whereNumber('interpreterBooking');
        });

        /* ---------- LOCAL GUIDE (admin) ---------- */
        Route::middleware('permission:non_medical_services')->group(function () {
            // content
            Route::get('local-guide', [LocalGuideContentController::class, 'adminIndex']);
            Route::put('local-guide/settings', [LocalGuideContentController::class, 'saveSettings']);
            Route::post('local-guide/{type}/reorder', [LocalGuideContentController::class, 'reorder']);
            Route::post('local-guide/{type}', [LocalGuideContentController::class, 'store']);
            Route::put('local-guide/{type}/{id}', [LocalGuideContentController::class, 'update'])->whereNumber('id');
            Route::delete('local-guide/{type}/{id}', [LocalGuideContentController::class, 'destroy'])->whereNumber('id');

            // bookings
            Route::get('local-guide-bookings', [LocalGuideBookingController::class, 'index']);
            Route::get('local-guide-bookings/{localGuideBooking}', [LocalGuideBookingController::class, 'show'])->whereNumber('localGuideBooking');
            Route::put('local-guide-bookings/{localGuideBooking}', [LocalGuideBookingController::class, 'update'])->whereNumber('localGuideBooking');
            Route::delete('local-guide-bookings/{localGuideBooking}', [LocalGuideBookingController::class, 'destroy'])->whereNumber('localGuideBooking');
        });

        /* Pore notun admin API emon kore add koro:
        Route::middleware('permission:queries')->group(function () {
            Route::apiResource('queries', QueryController::class);
        });
        */
    });
});
