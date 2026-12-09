<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CheckinController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\OTCheckinController;
use App\Http\Controllers\EvaluateController;
use App\Http\Controllers\FileUploadController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LineWebhookController;
use App\Http\Controllers\RoomController;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit')
    ->middleware('throttle:5,1');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth:web,executive'])->group(function () {

Route::get('/', [UserController::class, 'index'])->name('index');

Route::get('/certificate', [UserController::class, 'certificate'])->name('certificate');
Route::post('/certificate/insert', [CertificateController::class, 'insertCertificate'])->name('certificate.insert');
Route::get('/certificate/view', [CertificateController::class, 'viewCertificate'])->name('certificate.view');
Route::post('/certificate/view/download/{id}', [CertificateController::class, 'downloadCertificate'])->name('certificate.download');

Route::get('/upload/{activityId}', [FileUploadController::class, 'showForm'])->name('upload');
Route::post('/upload/add', [FileUploadController::class, 'addAnswer'])->name('upload.add');

Route::get('/checkin', [CheckinController::class, 'showActivities'])->name('checkin.index');
Route::post('/checkin/{activityId}', [CheckinController::class, 'checkin'])->name('checkin');

Route::get('/evaluate/{activityId}', [EvaluateController::class, 'showEvaluate'])->name('evaluate');
Route::post('/evaluate/add', [EvaluateController::class, 'addEvaluate'])->name('evaluate.add');

Route::get('/booking', [BookController::class, 'index'])->name('booking');
Route::get('/booking/check', [BookController::class, 'checkBooking'])->name('booking.check');
Route::get('/booking/rooms/{room}/image', [RoomController::class, 'image'])->name('booking.room.image');
Route::get('/booking/submit', [BookController::class, 'submitBooking'])->name('booking.submit');
Route::post('/booking/approve/{id}', [BookController::class, 'approveBooking'])->name('booking.approve');
Route::post('/booking/cancel/{id}', [BookController::class, 'cancelBooking'])->name('booking.cancel');

Route::match(['get', 'post'], '/webhook/line', [LineWebhookController::class, 'handleWebhook'])->name('webhook.line');

Route::middleware([
    \App\Http\Middleware\IsOTUser::class,
])->group(function () {
    Route::get('/ot-checkin', [OTCheckinController::class, 'showActivities'])->name('otcheckin.index');
    Route::post('/ot-checkin/{activityId}', [OTCheckinController::class, 'checkin'])->name('otcheckin');
    Route::post('/ot-checkout/{activityId}', [OTCheckinController::class, 'checkout'])->name('otcheckout');
});

Route::middleware([
    \App\Http\Middleware\IsAdmin::class,
])->group(function () {
    Route::get('/admin/register', [App\Http\Controllers\HomeController::class, 'register'])->name('admin.register');
    Route::post('/admin/register', [App\Http\Controllers\HomeController::class, 'submit'])->name('admin.register.submit');
    Route::put('/admin/remove/{studentcode}', [App\Http\Controllers\HomeController::class, 'removeAdmin'])->name('admin.remove');
    Route::get('/admin/register/search', [App\Http\Controllers\HomeController::class, 'searchAdmin'])->name('admin.register.search');
    Route::get('/admin/generate-hash', [App\Http\Controllers\HomeController::class, 'generateHash'])->name('admin.generateHash');

    Route::get('/admin/activities', [CheckinController::class, 'showadminActivities'])->name('admin.checkin.index');
    Route::post('/admin/activities/reset', [CheckinController::class, 'resetTable'])->name('admin.checkin.reset');
    Route::post('/admin/activities/add', [CheckinController::class, 'addActivity'])->name('admin.checkin.add');
    Route::put('/admin/activities/updateStatus/{activityId}', [CheckinController::class, 'updateStatus'])->name('admin.checkin.updateStatus');
    Route::delete('/admin/activities/delete/{activityId}', [CheckinController::class, 'deleteActivity'])->name('admin.activities.delete');
    Route::put('/admin/activities/is_active/{activityId}', [CheckinController::class, 'toggleActivityStatus'])->name('admin.checkin.toggle');
    Route::get('/admin/activities/edit/{activityId}', [CheckinController::class, 'editActivity'])->name('admin.checkin.edit');
    Route::put('/admin/activities/update/{activityId}', [CheckinController::class, 'updateActivity'])->name('admin.checkin.update');
    Route::get('/admin/activities/download', [CheckinController::class, 'downloadActivities'])->name('admin.activities.download');

    Route::get('/admin/checkin', [CheckinController::class, 'showadminCheckins'])->name('admin.checkin');
    Route::post('/admin/checkin/updateStatus/{activityId}', [CheckinController::class, 'search'])->name('admin.checkin.searchStatus');
    Route::get('/admin/checkin/search', [CheckinController::class, 'searchCheckin'])->name('admin.checkin.search');
    Route::post('/admin/checkin/reset', [CheckinController::class, 'resetCheckins'])->name('admin.checkin.resetCheckins');
    Route::get('/admin/checkin/filterByStatus', [CheckinController::class, 'filterByStatus'])->name('admin.checkin.filterByStatus');
    Route::get('/admin/checkin/export', [CheckinController::class, 'exportCheckins'])->name('admin.checkin.export');
    Route::get('/admin/checkinAll/export', [CheckinController::class, 'exportAllCheckins'])->name('admin.checkinAll.export');
    Route::post('/admin/checkin/approveAll', [CheckinController::class, 'approveAllPending'])->name('admin.checkin.approveAll');
    Route::delete('/admin/checkin/delete/{checkinId}', [CheckinController::class, 'deleteCheckin'])->name('admin.checkin.delete');
    Route::get('/admin/checkin/search', [CheckinController::class, 'search'])->name('admin.checkin.search');

    Route::get('/admin/certificate', [CertificateController::class, 'showCertificateAdmin'])->name('admin.certificate');
    Route::get('/admin/certificate/search', [CertificateController::class, 'searchCertificate'])->name('admin.certificate.search');
    Route::post('/admin/certificate/reset', [CertificateController::class, 'resetCertificates'])->name('admin.certificate.reset');
    Route::get('/admin/certificate/download', [CertificateController::class, 'downloadCertificates'])->name('admin.certificate.download');

    Route::get('/admin/ot-user', [OTCheckinController::class, 'showOTUser'])->name('admin.otuser');
    Route::post('/admin/ot-user', [OTCheckinController::class, 'OTsubmit'])->name('admin.otuser.submit');
    Route::put('/admin/ot-user/{studentcode}', [OTCheckinController::class, 'removeOTAdmin'])->name('admin.otuser.remove');
    Route::get('/admin/ot-user/search', [OTCheckinController::class, 'searchOTAdmin'])->name('admin.otuser.search');

    Route::get('/admin/ot-checkin', [OTCheckinController::class, 'showadminCheckins'])->name('admin.otcheckin');
    Route::put('/admin/ot-checkin/updateStatus/{checkinId}', [OTCheckinController::class, 'updateStatus'])->name('admin.otcheckin.updateStatus');
    Route::get('/admin/ot-checkin/search', [OTCheckinController::class, 'searchCheckin'])->name('admin.otcheckin.search');
    Route::post('/admin/ot-checkin/reset', [OTCheckinController::class, 'resetCheckins'])->name('admin.otcheckin.resetCheckins');
    Route::get('/admin/ot-checkin/filterByStatus', [OTCheckinController::class, 'filterByStatus'])->name('admin.otcheckin.filterByStatus');
    Route::get('/admin/ot-checkin/export', [OTCheckinController::class, 'exportCheckins'])->name('admin.otcheckin.export');
    Route::get('/admin/ot-checkinAll/export', [OTCheckinController::class, 'exportAllCheckins'])->name('admin.otcheckinAll.export');
    Route::post('/admin/ot-checkin/approveAll', [OTCheckinController::class, 'approveAllPending'])->name('admin.otcheckin.approveAll');
    Route::delete('/admin/ot-checkin/delete/{checkinId}', [OTCheckinController::class, 'deleteCheckin'])->name('admin.otcheckin.delete');

    Route::get('/admin/ot-activities', [OTCheckinController::class, 'showadminActivities'])->name('admin.otactivity.index');
    Route::post('/admin/ot-activities/reset', [OTCheckinController::class, 'resetTable'])->name('admin.otactivity.reset');
    Route::post('/admin/ot-activities/add', [OTCheckinController::class, 'addActivity'])->name('admin.otactivity.add');
    Route::put('/admin/ot-activities/updateStatus/{activityId}', [OTCheckinController::class, 'updateStatus'])->name('admin.otactivity.updateStatus');
    Route::delete('/admin/ot-activities/delete/{activityId}', [OTCheckinController::class, 'deleteActivity'])->name('admin.otactivity.delete');
    Route::put('/admin/ot-activities/is_active/{activityId}', [OTCheckinController::class, 'toggleActivityStatus'])->name('admin.otactivity.toggle');
    Route::get('/admin/ot-activities/edit/{activityId}', [OTCheckinController::class, 'editActivity'])->name('admin.otactivity.edit');
    Route::put('/admin/ot-activities/update/{activityId}', [OTCheckinController::class, 'updateActivity'])->name('admin.otactivity.update');

    Route::get('/admin/evaluate', [EvaluateController::class, 'viewEvaluations'])->name('admin.evaluations');
    Route::get('/admin/evaluate/show/{activityId}', [EvaluateController::class, 'showEvaluations'])->name('admin.evaluate.show');
    Route::put('/admin/evaluate/update/{evaluationId}', [EvaluateController::class, 'updateStatus'])->name('admin.evaluate.status.update');
    Route::delete('/admin/evaluate/delete/{evaluationId}', [EvaluateController::class, 'deleteEvaluation'])->name('admin.evaluate.delete');
    Route::get('/admin/evaluate/search', [EvaluateController::class, 'searchEvaluations'])->name('admin.evaluate.search');
    Route::get('/admin/evaluate/export', [EvaluateController::class, 'exportEvaluations'])->name('admin.evaluate.export');
    Route::get('/admin/evaluate/filterByStatus', [EvaluateController::class, 'filterByStatus'])->name('admin.evaluate.filterByStatus');
    Route::post('/admin/evaluate/reset', [EvaluateController::class, 'resetEvaluations'])->name('admin.evaluate.reset');

    Route::get('/admin/form', [FileUploadController::class, 'FormController'])->name('form.controller');
    Route::delete('/admin/form/delete/{id}', [FileUploadController::class, 'deleteForm'])->name('admin.form.delete');
    Route::get('/admin/form/search', [FileUploadController::class, 'searchForm'])->name('admin.form.search');
    Route::post('/admin/form/reset', [FileUploadController::class, 'resetForms'])->name('admin.form.reset');
    Route::get('/admin/form/answer/{id}', [FileUploadController::class, 'showAnswer'])->name('admin.form.answer');
    Route::get('/admin/form/export', [FileUploadController::class, 'exportForms'])->name('admin.form.export');

    Route::get('/admin/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/dashboard/filter', [DashboardController::class, 'filterDashboard'])->name('filter.dashboard');
    Route::get('/admin/dashboard/download', [DashboardController::class, 'downloadDashboard'])->name('download.dashboard');

    Route::get('/admin/room', [RoomController::class, 'showAdminRoom'])->name('admin.room');
    Route::get('/admin/room/create', [RoomController::class, 'createRoom'])->name('admin.room.create');
    Route::post('/admin/room/uploadImage/{roomId}', [RoomController::class, 'uploadImage'])->name('admin.room.uploadImage');
    Route::get('/admin/room/delete', [RoomController::class, 'deleteRoom'])->name('admin.room.delete');

    Route::get('/admin/booking', [BookController::class, 'showAdminBook'])->name('admin.booking');
});

Route::middleware([\App\Http\Middleware\IsAdmin::class])->middleware('auth:executive')->group(function () {
    Route::match(['patch', 'post'], '/admin/booking/updateStatus/{id}', [BookController::class, 'updateBookingStatus'])->name('admin.booking.updateStatus');
    Route::get('/admin/room/edit/{room_id}', [RoomController::class, 'editRoom'])->name('admin.room.edit');
    Route::post('/admin/room/update/{roomId}', [RoomController::class, 'updateRoom'])->name('admin.room.update');
    Route::delete('/admin/booking/delete/{id}', [BookController::class, 'deleteBooking'])->name('admin.booking.delete');
});
});

// ═══════════════════════════════════════════════════════════════
//  AERIS MODULE ROUTES
//  All require executive guard (lecturer / admin / superadmin)
//  except Appointments & Complaints & Library & Events which
//  also allow web guard (students).
// ═══════════════════════════════════════════════════════════════

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AerisEventController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\EMeetingController;
use App\Http\Controllers\EOfficeController;
use App\Http\Controllers\SupplyController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\WorkloadController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\SignatureController;

// ── Public short-URL redirect (no auth) ──────────────────────────────────
Route::get('/r/{slug}', [ShortUrlController::class, 'redirect'])->name('aeris.r');

// ── Routes accessible by both students (web) AND executives ──────────────
Route::middleware(['auth:web,executive'])->group(function () {

    // Appointments (students browse & book; exec manage slots)
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('aeris.appointments.index');
    Route::post('/appointments/{appointment}/book', [AppointmentController::class, 'book'])->name('aeris.appointments.book');

    // Complaints
    Route::get('/complaints', [ComplaintController::class, 'index'])->name('aeris.complaints.index');
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('aeris.complaints.store');

    // Aeris Events
    Route::get('/aeris-events', [AerisEventController::class, 'index'])->name('aeris.events.index');
    Route::post('/aeris-events/{event}/checkin', [AerisEventController::class, 'checkin'])->name('aeris.events.checkin');

    // Library
    Route::get('/library', [LibraryController::class, 'index'])->name('aeris.library.index');
    Route::post('/library/{book}/borrow', [LibraryController::class, 'borrow'])->name('aeris.library.borrow');
    Route::post('/library/borrowings/{borrowing}/return', [LibraryController::class, 'return'])->name('aeris.library.return');
    Route::get('/library/history', [LibraryController::class, 'history'])->name('aeris.library.history');

    // Supplies — request
    Route::get('/supplies', [SupplyController::class, 'index'])->name('aeris.supplies.index');
    Route::post('/supplies/{supply}/request', [SupplyController::class, 'requestItem'])->name('aeris.supplies.request');

    // Exams — take & submit
    Route::get('/exams', [ExamController::class, 'index'])->name('aeris.exams.index');
    Route::get('/exams/{exam}/take', [ExamController::class, 'take'])->name('aeris.exams.take');
    Route::post('/exams/{exam}/submit', [ExamController::class, 'submit'])->name('aeris.exams.submit');
});

// ── Executive-only routes (lecturer / admin / superadmin) ────────────────
Route::middleware(['auth:executive', 'is_lecturer'])->group(function () {

    // Appointments — create / approve / delete
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('aeris.appointments.store');
    Route::post('/appointments/{appointment}/approve', [AppointmentController::class, 'approve'])->name('aeris.appointments.approve');
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('aeris.appointments.destroy');

    // Complaints — admin update
    Route::patch('/complaints/{complaint}', [ComplaintController::class, 'update'])->name('aeris.complaints.update');

    // Aeris Events — create / delete / participants
    Route::post('/aeris-events', [AerisEventController::class, 'store'])->name('aeris.events.store');
    Route::delete('/aeris-events/{event}', [AerisEventController::class, 'destroy'])->name('aeris.events.destroy');
    Route::get('/aeris-events/{event}/participants', [AerisEventController::class, 'participants'])->name('aeris.events.participants');

    // Library — add / delete books
    Route::post('/library', [LibraryController::class, 'store'])->name('aeris.library.store');
    Route::delete('/library/{book}', [LibraryController::class, 'destroy'])->name('aeris.library.destroy');

    // E-Meeting
    Route::get('/emeetings', [EMeetingController::class, 'index'])->name('aeris.emeetings.index');
    Route::post('/emeetings', [EMeetingController::class, 'store'])->name('aeris.emeetings.store');
    Route::post('/emeetings/{meeting}/respond', [EMeetingController::class, 'respond'])->name('aeris.emeetings.respond');
    Route::patch('/emeetings/{meeting}/minutes', [EMeetingController::class, 'updateMinutes'])->name('aeris.emeetings.minutes');
    Route::delete('/emeetings/{meeting}', [EMeetingController::class, 'destroy'])->name('aeris.emeetings.destroy');

    // E-Office
    Route::get('/eoffice', [EOfficeController::class, 'index'])->name('aeris.eoffice.index');
    Route::post('/eoffice', [EOfficeController::class, 'store'])->name('aeris.eoffice.store');
    Route::patch('/eoffice/{document}/status', [EOfficeController::class, 'updateStatus'])->name('aeris.eoffice.status');
    Route::delete('/eoffice/{document}', [EOfficeController::class, 'destroy'])->name('aeris.eoffice.destroy');

    // Supplies — manage
    Route::post('/supplies', [SupplyController::class, 'storeSupply'])->name('aeris.supplies.store');
    Route::patch('/supplies/requests/{supplyRequest}', [SupplyController::class, 'updateRequest'])->name('aeris.supplies.update');

    // Receipts
    Route::get('/receipts', [ReceiptController::class, 'index'])->name('aeris.receipts.index');
    Route::post('/receipts', [ReceiptController::class, 'store'])->name('aeris.receipts.store');
    Route::delete('/receipts/{receipt}', [ReceiptController::class, 'destroy'])->name('aeris.receipts.destroy');

    // Workloads
    Route::get('/workloads', [WorkloadController::class, 'index'])->name('aeris.workloads.index');
    Route::post('/workloads', [WorkloadController::class, 'store'])->name('aeris.workloads.store');
    Route::patch('/workloads/{workload}/status', [WorkloadController::class, 'updateStatus'])->name('aeris.workloads.status');
    Route::delete('/workloads/{workload}', [WorkloadController::class, 'destroy'])->name('aeris.workloads.destroy');

    // Exams — manage
    Route::post('/exams', [ExamController::class, 'store'])->name('aeris.exams.store');
    Route::get('/exams/{exam}/questions', [ExamController::class, 'questions'])->name('aeris.exams.questions');
    Route::post('/exams/{exam}/questions', [ExamController::class, 'storeQuestion'])->name('aeris.exams.questions.store');
    Route::delete('/exams/questions/{question}', [ExamController::class, 'destroyQuestion'])->name('aeris.exams.questions.destroy');
    Route::patch('/exams/{exam}/toggle', [ExamController::class, 'toggle'])->name('aeris.exams.toggle');
    Route::get('/exams/{exam}/results', [ExamController::class, 'results'])->name('aeris.exams.results');

    // Short URLs
    Route::get('/short-urls', [ShortUrlController::class, 'index'])->name('aeris.shorturls.index');
    Route::post('/short-urls', [ShortUrlController::class, 'store'])->name('aeris.shorturls.store');
    Route::delete('/short-urls/{shortUrl}', [ShortUrlController::class, 'destroy'])->name('aeris.shorturls.destroy');

    // Signatures
    Route::get('/signatures', [SignatureController::class, 'index'])->name('aeris.signatures.index');
    Route::get('/signatures/image', [SignatureController::class, 'image'])->name('aeris.signatures.image');
    Route::post('/signatures', [SignatureController::class, 'store'])->name('aeris.signatures.store');
    Route::post('/signatures/verify-pin', [SignatureController::class, 'verifyPin'])->name('aeris.signatures.verify');
});
