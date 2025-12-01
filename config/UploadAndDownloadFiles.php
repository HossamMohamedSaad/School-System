<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default disk
    |--------------------------------------------------------------------------
    */
    'disk' => 'public',

    /*
    |--------------------------------------------------------------------------
    | Profiles
    | كل بروفايل يمثل "نوع/حقل" أو "input" عندك
    |--------------------------------------------------------------------------
    */
    'profiles' => [

        // مثال: ملفات الطلاب
        'stu' => [
            'disk' => 'public',
            'directory' => 'uploads/students',
            'allowed_extensions' => ['jpg', 'jpeg', 'png', 'pdf', 'mp4', 'doc', 'docx'],
            'max_size_mb' => 10,
        ],

        // مثال: اولياء الأمور
        'par' => [
            'disk' => 'public',
            'directory' => 'uploads/parents',
            'allowed_extensions' => ['jpg', 'jpeg', 'png', 'pdf'],
            'max_size_mb' => 5,
        ],
        'book' => [
            'disk' => 'book',
            'directory' => 'uploads/books',
            'allowed_extensions' => ['jpg', 'jpeg', 'png', 'pdf'],
            'max_size_mb' => 10,
        ],

        // أنواع عامة للاستخدام مع الدوال المتخصصة
        'images' => [
            'disk' => 'public',
            'directory' => 'uploads/images',
            'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            'max_size_mb' => 5,
        ],

        'videos' => [
            'disk' => 'public',
            'directory' => 'uploads/videos',
            'allowed_extensions' => ['mp4', 'mov', 'avi', 'mkv', 'webm'],
            'max_size_mb' => 100,
        ],

        'pdf' => [
            'disk' => 'public',
            'directory' => 'uploads/pdfs',
            'allowed_extensions' => ['pdf'],
            'max_size_mb' => 20,
        ],

        'excel' => [
            'disk' => 'public',
            'directory' => 'uploads/excel',
            'allowed_extensions' => ['xls', 'xlsx', 'csv'],
            'max_size_mb' => 10,
        ],

        'word' => [
            'disk' => 'public',
            'directory' => 'uploads/word',
            'allowed_extensions' => ['doc', 'docx'],
            'max_size_mb' => 10,
        ],

        'powerpoint' => [
            'disk' => 'public',
            'directory' => 'uploads/ppt',
            'allowed_extensions' => ['ppt', 'pptx'],
            'max_size_mb' => 20,
        ],

    ],

];
