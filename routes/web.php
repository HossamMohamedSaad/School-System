<?php
use GuzzleHttp\Middleware;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Livewire\AddParent;

// this is for guest if want to access the dashboard
// Route::group(["Middleware"=>["guest"]], function () {
//     Route::get('/', function () {
//         return view('auth.login');
//     });
// });
	Route::get  ('/selection', [App\Http\Controllers\HomeController::class, 'index'])->name('selection');
    Route::group([ "namespace" => "Auth"],function(){

        Route::get('/newlogin/{type}', [App\Http\Controllers\Auth\LoginController::class , "loginForm"])->middleware('guest')->name('login.show');
        Route::post('/newlogin', [App\Http\Controllers\Auth\LoginController::class , "newlogin"])->name('newlogin');
        Route::post('/newlogout/{type}', [App\Http\Controllers\Auth\LoginController::class , "newlogout"])->name('newlogout');
        
    });
    
    
    
    // the main route for the application
    Route::group(
        [
            'prefix' => LaravelLocalization::setLocale(),
            'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
        ], function(){ //...
            
            // auth routes
    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
    require __DIR__ . '/auth.php';

    // dashboard routes
    Route::get('/dashboard', function () {
    return view('dashboard');})->middleware(['auth'])->name('dashboard');
    

    Route::get('/dashboard', function () {
    return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');

    // grades routes
	Route::get  ('grades'             , [App\Http\Controllers\Grades\GradeController::class, 'index'])->name('grades.index');
	Route::post ('grades'             , [App\Http\Controllers\Grades\GradeController::class, 'store'])->name('grades.store');
	Route::patch ('grades/update'       , [App\Http\Controllers\Grades\GradeController::class, 'update'])->name('grades.update');
	Route::post ('grades/destroy'       , [App\Http\Controllers\Grades\GradeController::class, 'destroy'])->name('grades.destroy');
    
    
    
    // classrooms routes
    Route::get  ('classrooms'             , [App\Http\Controllers\Classrooms\ClassroomController::class, 'index'])->name('classrooms.index');
    Route::post ('classrooms'             , [App\Http\Controllers\Classrooms\ClassroomController::class, 'store'])->name('classrooms.store');
    Route::patch ('classrooms/update'       , [App\Http\Controllers\Classrooms\ClassroomController::class, 'update'])->name('classrooms.update');
    Route::delete ('classrooms/destroy'       , [App\Http\Controllers\Classrooms\ClassroomController::class, 'destroy'])->name('classrooms.destroy');
    Route::post ('classrooms/destroy_all'       , [App\Http\Controllers\Classrooms\ClassroomController::class, 'destroy_all'])->name('classrooms.delete_all');
    Route::post ('classrooms/filter'       , [App\Http\Controllers\Classrooms\ClassroomController::class, 'filter'])->name('classrooms.filter');
   
   
   
   
    // sections routes
    Route::get  ('section'             , [App\Http\Controllers\sections\SectionController::class, 'index'])->name('section.index');
    Route::post ('section'             , [App\Http\Controllers\sections\SectionController::class, 'store'])->name('section.store');
    Route::patch ('section/update'       , [App\Http\Controllers\sections\SectionController::class, 'update'])->name('section.update');
    Route::delete ('section/destroy'       , [App\Http\Controllers\sections\SectionController::class, 'destroy'])->name('section.destroy');
    Route::get('section/classes/{id}', [App\Http\Controllers\sections\SectionController::class, 'getclasses']);
   
   
   
   
    // teachers routes
    Route::get  ('teacher'             , [ App\Http\Controllers\Teachers\TeacherController::class, 'index'])->name('teacher.index');
    Route::post ('teacher/store'             , [App\Http\Controllers\Teachers\TeacherController::class, 'store'])->name('teacher.store');
    Route::get ('teacher/create'             , [App\Http\Controllers\Teachers\TeacherController::class, 'create'])->name('teacher.create');
    Route::patch ('teacher'       , [App\Http\Controllers\Teachers\TeacherController::class, 'update'])->name('teacher.update');
    Route::get ('teacher/{id}/edit'       , [App\Http\Controllers\Teachers\TeacherController::class, 'edit'])->name('teacher.edit');
    Route::delete ('teacher/destroy'       , [App\Http\Controllers\Teachers\TeacherController::class, 'destroy'])->name('teacher.destroy');




    // students routes
    Route::get  ('student'             , [App\Http\Controllers\student\StudentController::class, 'index'])->name('student.index');
    Route::get  ('Get_classrooms/{id}'             , [App\Http\Controllers\student\StudentController::class, 'Get_classrooms'])->name('student.Get_classrooms');
    Route::get  ('Get_Sections/{id}'             , [App\Http\Controllers\student\StudentController::class, 'Get_Sections'])->name('student.Get_Sections');
    Route::post ('student/store'             , [App\Http\Controllers\student\StudentController::class, 'store'])->name('student.store');
    Route::post ('student/UploadAttachment'             , [App\Http\Controllers\student\StudentController::class, 'Upload_attachment'])->name('student.Upload_attachment');
    Route::get ('student/create'             , [App\Http\Controllers\student\StudentController::class, 'create'])->name('student.create');
    Route::put ('student/update'       , [App\Http\Controllers\student\StudentController::class, 'update'])->name('student.update');
    Route::get ('student/{id}/show'       , [App\Http\Controllers\student\StudentController::class, 'show'])->name('student.show');
    Route::get ('student/{id}/edit'       , [App\Http\Controllers\student\StudentController::class, 'edit'])->name('student.edit');
    Route::delete ('student/destroy'       , [App\Http\Controllers\student\StudentController::class, 'destroy'])->name('student.destroy');
    Route::get('Download_attachment/{studentsname}/{filename}', [App\Http\Controllers\student\StudentController::class, 'Download_attachment'])->name('Download_attachment');
    Route::post('Delete_attachment', [App\Http\Controllers\student\StudentController::class, 'Delete_attachment'])->name('Delete_attachment');
    
    
    
    
    
    // promotion routes
    Route::get  ('promotion'             , [ App\Http\Controllers\student\PromotionsController::class, 'index'])->name('promotion.index');
    Route::get  ('promotion/create'             , [ App\Http\Controllers\student\PromotionsController::class, 'create'])->name('promotion.create');
    Route::post ('promotion/store'             , [App\Http\Controllers\student\PromotionsController::class, 'store'])->name('promotion.store');
    Route::delete ('promotion/destroy'             , [App\Http\Controllers\student\PromotionsController::class, 'destroy'])->name('promotion.destroy');
    
    // graduate routes
    Route::get  ('graduate'             , [ App\Http\Controllers\student\graduateController::class, 'index'])->name('graduate.index');
    Route::get  ('graduate/create'             , [ App\Http\Controllers\student\graduateController::class, 'create'])->name('graduate.create');
    Route::post ('graduate/store'             , [App\Http\Controllers\student\graduateController::class, 'store'])->name('graduate.store');
    Route::put ('graduate/update'             , [App\Http\Controllers\student\graduateController::class, 'update'])->name('graduate.update');
    Route::delete ('graduate/destroy'             , [App\Http\Controllers\student\graduateController::class, 'destroy'])->name('graduate.destroy');
    
    
    // fees routes
    Route::get  ('fees'             , [ App\Http\Controllers\student\FeesController::class, 'index'])->name('fees.index');
    Route::get  ('fees/create'             , [ App\Http\Controllers\student\FeesController::class, 'create'])->name('fees.create');
    Route::post ('fees/store'             , [App\Http\Controllers\student\FeesController::class, 'store'])->name('fees.store');
    Route::put ('fees/update'             , [App\Http\Controllers\student\FeesController::class, 'update'])->name('fees.update');
    Route::delete ('fees/destroy'             , [App\Http\Controllers\student\FeesController::class, 'destroy'])->name('fees.destroy');
    
    
    // fees_inv routes
    Route::get  ('fees/inv'             , [ App\Http\Controllers\student\FeesInvoicesController::class, 'index'])->name('Fees_Invoices.index');
    Route::get  ('fees/inv/{id}/show'             , [ App\Http\Controllers\student\FeesInvoicesController::class, 'show'])->name('Fees_Invoices.show');
    Route::get ('fees/inv/{id}/edit'       , [App\Http\Controllers\student\FeesInvoicesController::class, 'edit'])->name('Fees_Invoices.edit');
    Route::post ('fees/inv/store'             , [App\Http\Controllers\student\FeesInvoicesController::class, 'store'])->name('Fees_Invoices.store');
    Route::put ('Fees_Invoices/update'             , [App\Http\Controllers\student\FeesInvoicesController::class, 'update'])->name('Fees_Invoices.update');
    Route::delete ('fees/{id}/destroy'             , [App\Http\Controllers\student\FeesInvoicesController::class, 'destroy'])->name('Fees_Invoices.destroy');

    // receipt_students routes
    Route::get  ('receipt_students'             , [ App\Http\Controllers\student\ReceiptStudentsController::class, 'index'])->name('receipt_students.index');
    Route::get  ('receipt_students/create'             , [ App\Http\Controllers\student\ReceiptStudentsController::class, 'create'])->name('receipt_students.create');
    Route::get  ('receipt_students/{id}/show'             , [ App\Http\Controllers\student\ReceiptStudentsController::class, 'show'])->name('receipt_students.show');
    Route::get  ('receipt_students/{id}/edit'             , [ App\Http\Controllers\student\ReceiptStudentsController::class, 'edit'])->name('receipt_students.edit');
    Route::post ('receipt_students/store'             , [App\Http\Controllers\student\ReceiptStudentsController::class, 'store'])->name('receipt_students.store');
    Route::put ('receipt_students/update'             , [App\Http\Controllers\student\ReceiptStudentsController::class, 'update'])->name('receipt_students.update');
    Route::delete ('receipt_students/destroy'             , [App\Http\Controllers\student\ReceiptStudentsController::class, 'destroy'])->name('receipt_students.destroy');
    


    // ProcessingFee routes
    Route::get  ('ProcessingFee'             , [ App\Http\Controllers\student\ProcessingFeeController::class, 'index'])->name('ProcessingFee.index');
    Route::get  ('ProcessingFee/create'             , [ App\Http\Controllers\student\ProcessingFeeController::class, 'create'])->name('ProcessingFee.create');
    Route::get  ('ProcessingFee/{id}/show'             , [ App\Http\Controllers\student\ProcessingFeeController::class, 'show'])->name('ProcessingFee.show');
    Route::get  ('ProcessingFee/{id}/edit'             , [ App\Http\Controllers\student\ProcessingFeeController::class, 'edit'])->name('ProcessingFee.edit');
    Route::post ('ProcessingFee/store'             , [App\Http\Controllers\student\ProcessingFeeController::class, 'store'])->name('ProcessingFee.store');
    Route::put ('ProcessingFee/update'             , [App\Http\Controllers\student\ProcessingFeeController::class, 'update'])->name('ProcessingFee.update');
    Route::delete ('ProcessingFee/destroy'             , [App\Http\Controllers\student\ProcessingFeeController::class, 'destroy'])->name('ProcessingFee.destroy');
    
    
    // Payment_students routes
    Route::get  ('Payment_students'             , [ App\Http\Controllers\student\PaymentController::class, 'index'])->name('Payment_students.index');
    Route::get  ('Payment_students/create'             , [ App\Http\Controllers\student\PaymentController::class, 'create'])->name('Payment_students.create');
    Route::get  ('Payment_students/{id}/show'             , [ App\Http\Controllers\student\PaymentController::class, 'show'])->name('Payment_students.show');
    Route::get  ('Payment_students/{id}/edit'             , [ App\Http\Controllers\student\PaymentController::class, 'edit'])->name('Payment_students.edit');
    Route::post ('Payment_students/store'             , [App\Http\Controllers\student\PaymentController::class, 'store'])->name('Payment_students.store');
    Route::put ('Payment_students/update'             , [App\Http\Controllers\student\PaymentController::class, 'update'])->name('Payment_students.update');
    Route::delete ('Payment_students/destroy'             , [App\Http\Controllers\student\PaymentController::class, 'destroy'])->name('Payment_students.destroy');
    
    // subjects routes
    Route::get  ('subjects'             , [ App\Http\Controllers\Subjects\SubjectController::class, 'index'])->name('subjects.index');
    Route::get  ('subjects/create'             , [ App\Http\Controllers\Subjects\SubjectController::class, 'create'])->name('subjects.create');
    Route::get  ('subjects/{id}/edit'             , [ App\Http\Controllers\Subjects\SubjectController::class, 'edit'])->name('subjects.edit');
    Route::post ('subjects/store'             , [App\Http\Controllers\Subjects\SubjectController::class, 'store'])->name('subjects.store');
    Route::patch ('subjects/update'             , [App\Http\Controllers\Subjects\SubjectController::class, 'update'])->name('subjects.update');
    Route::delete ('subjects/destroy'             , [App\Http\Controllers\Subjects\SubjectController::class, 'destroy'])->name('subjects.destroy');
    
    
    // Attendance routes
    Route::get  ('Attendance'             , [ App\Http\Controllers\student\AttendanceController::class, 'index'])->name('Attendance.index');
    Route::get  ('Attendance/create'             , [ App\Http\Controllers\student\AttendanceController::class, 'create'])->name('Attendance.create');
    Route::get  ('Attendance/{id}/show'             , [ App\Http\Controllers\student\AttendanceController::class, 'show'])->name('Attendance.show');
    Route::post ('Attendance/store'             , [App\Http\Controllers\student\AttendanceController::class, 'store'])->name('Attendance.store');
    
     // Quizzes routes
    Route::get  ('Quizzes'             , [ App\Http\Controllers\Quizze\QuizzeController::class, 'index'])->name('Quizzes.index');
    Route::get  ('Quizzes/create'             , [ App\Http\Controllers\Quizze\QuizzeController::class, 'create'])->name('Quizzes.create');
    Route::get  ('Quizzes/{id}/edit'             , [ App\Http\Controllers\Quizze\QuizzeController::class, 'edit'])->name('Quizzes.edit');
    Route::post ('Quizzes/store'             , [App\Http\Controllers\Quizze\QuizzeController::class, 'store'])->name('Quizzes.store');
    Route::put ('Quizzes/update'             , [App\Http\Controllers\Quizze\QuizzeController::class, 'update'])->name('Quizzes.update');
    Route::delete ('Quizzes/destroy'             , [App\Http\Controllers\Quizze\QuizzeController::class, 'destroy'])->name('Quizzes.destroy');
    
     // questions routes
    Route::get  ('questions'             , [ App\Http\Controllers\Questions\QuestionController::class, 'index'])->name('questions.index');
    Route::get  ('questions/create'             , [ App\Http\Controllers\Questions\QuestionController::class, 'create'])->name('questions.create');
    Route::get  ('questions/{id}/edit'             , [ App\Http\Controllers\Questions\QuestionController::class, 'edit'])->name('questions.edit');
    Route::post ('questions/store'             , [App\Http\Controllers\Questions\QuestionController::class, 'store'])->name('questions.store');
    Route::put ('questions/update'             , [App\Http\Controllers\Questions\QuestionController::class, 'update'])->name('questions.update');
    Route::delete ('questions/destroy'             , [App\Http\Controllers\Questions\QuestionController::class, 'destroy'])->name('questions.destroy');
    
    // online_classes routes
    Route::get  ('online_classes'                , [ App\Http\Controllers\student\OnlineClasseController::class, 'index'])->name('online_classes.index');
    Route::get  ('online_classes/create'         , [ App\Http\Controllers\student\OnlineClasseController::class, 'create'])->name('online_classes.create');
    Route::get  ('online_classes/{id}/edit'      , [ App\Http\Controllers\student\OnlineClasseController::class, 'edit'])->name('online_classes.edit');
    Route::post ('online_classes/store'          , [App\Http\Controllers\student\OnlineClasseController::class, 'store'])->name('online_classes.store');
    Route::put ('online_classes/update'          , [App\Http\Controllers\student\OnlineClasseController::class, 'update'])->name('online_classes.update');
    Route::delete ('online_classes/destroy'      , [App\Http\Controllers\student\OnlineClasseController::class, 'destroy'])->name('online_classes.destroy');
    Route::get ('online_classes/indirectCreate'  , [App\Http\Controllers\student\OnlineClasseController::class, 'indirectCreate'])->name('indirect.create');
    Route::post ('online_classes/storeIndirect'  , [App\Http\Controllers\student\OnlineClasseController::class, 'storeIndirect'])->name('indirect.store');
    
    // library routes
    Route::get  ('library'              , [ App\Http\Controllers\student\LibraryController::class, 'index'])->name('library.index');
    Route::get  ('library/create'       , [ App\Http\Controllers\student\LibraryController::class, 'create'])->name('library.create');
    Route::get  ('download_file/{filename}',[ App\Http\Controllers\student\LibraryController::class, 'downloadAttachment'])->name('downloadAttachment');
    Route::get  ('library/{id}/edit'    , [ App\Http\Controllers\student\LibraryController::class, 'edit'])->name('library.edit');
    Route::post ('library/store'        , [App\Http\Controllers\student\LibraryController::class, 'store'])->name('library.store');
    Route::put ('library/update'        , [App\Http\Controllers\student\LibraryController::class, 'update'])->name('library.update');
    Route::delete ('library/destroy'    , [App\Http\Controllers\student\LibraryController::class, 'destroy'])->name('library.destroy');
    

    Route::get  ('settings'             , [App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::put  ('settings/update'             , [App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');
    
});


// livewire parent form route
Route::view('/parent-form', 'livewire.add_form')->name('add_parent');

require __DIR__ . '/teacher.php';   
require __DIR__ . '/student.php';