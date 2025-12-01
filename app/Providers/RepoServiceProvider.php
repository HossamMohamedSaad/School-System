<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepoServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
         $this->app->bind('App\Repository\TeacherRepositoryInterface',           'App\Repository\TeacherRepository');
         $this->app->bind('App\Repository\studentRepositoryInterface',           'App\Repository\studentRepository');
         $this->app->bind('App\Repository\promotionRepositoryInterface',         'App\Repository\promotionRepository');
         $this->app->bind('App\Repository\gradRepositoryInterface',              'App\Repository\gradRepository');
         $this->app->bind('App\Repository\FeesRepositoryInterface',              'App\Repository\FeesRepository');
         $this->app->bind('App\Repository\FeeInvoicesRepositoryInterface',       'App\Repository\FeeInvoicesRepository');
         $this->app->bind('App\Repository\ReceiptStudentsRepositoryInterface',   'App\Repository\ReceiptStudentsRepository');
         $this->app->bind('App\Repository\ProcessingFeeRepositoryInterface',     'App\Repository\ProcessingFeeRepository');
         $this->app->bind('App\Repository\PaymentRepositoryInterface',           'App\Repository\PaymentRepository');
         $this->app->bind('App\Repository\AttendanceRepositoryInterface',        'App\Repository\AttendanceRepository');
         $this->app->bind('App\Repository\SubjectRepositoryInterface',           'App\Repository\SubjectRepository');
         $this->app->bind('App\Repository\QuizzeRepositoryInterface',            'App\Repository\QuizzeRepository');
         $this->app->bind('App\Repository\QuestionRepositoryInterface',          'App\Repository\QuestionRepository');
         $this->app->bind('App\Repository\LibraryRepositoryInterface',           'App\Repository\LibraryRepository');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
