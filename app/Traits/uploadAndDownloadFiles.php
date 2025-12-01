<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

trait UploadAndDownloadFiles
{

    // use App\Traits\UploadAndDownloadFiles;
    // use UploadAndDownloadFiles;
 

    // Usage examples:
    // 1 لرفع الملفات بدون اي قيود 
    // 2 لرفع الملفات باستخدام القيود داخل الكونفيج لذلك النوع
    // 3 لرفع الملفات باستخدام البروفايل داخل الكونفج
    // 4 للحذف باستخدام المسار و الديسك 
    // 5 للتنزيل باستخدام المسارو الديسك


    //   *******************  1   *************************
    //  $path = $this->uploadAnyDirectNoValidation($request->file('file'), 'public', 'uploads/tmp');
    //  $path = $this->uploadFileDirect($request->file('file'), 'public', 'uploads/tmp');
    // // ترفع أي ملف مباشرة بدون تحقق من الامتداد أو الحجم (غير آمن للاستخدام مع المستخدمين)
    // زي بعض بالضبط
    //   *******************  1   *************************
    
    
    
    
    //   *******************  2   *************************
    //  $path = $this->uploadPowerPointDirect($request->file('file'), 'public', 'uploads/tmp');
    //  $path = $this->uploadWordDirect($request->file('file'), 'public', 'uploads/tmp');
    //  $path = $this->uploadExcelDirect($request->file('file'), 'public', 'uploads/tmp');
    //  $path = $this->uploadPdfDirect($request->file('file'), 'public', 'uploads/tmp');
    //  $path = $this->uploadVideoDirect($request->file('file'), 'public', 'uploads/tmp');
    //  $path = $this->uploadImageDirect($request->file('file'), 'public', 'uploads/tmp');
    // تستخدم الفالياشن و الحجم من الكونفيج     
    // كل ملف بيروح ع الجزء بتاعه في الكونفيج
    
    //   *******************  2   *************************
    
    
    
    //   *******************  3   *************************
    //  $path = $this->uploadByProfile($request->file('file'), 'stu');
    //      // ترفع أي ملف حسب إعدادات بروفايل stu من الكونفيج (امتدادات، حجم، مسار...)
    //
    //  $path = $this->uploadImageByProfile($request->file('file'), 'stu');
    //  $path = $this->uploadVideoByProfile($request->file('file'), 'stu');
    // مثلها مثل الاعلي
    // كل النوع ده زي بعضة بيستخدم البروفايل لكن الاختلاف ف الاسم بس
    //   *******************  3   *************************
    
    
    
    //
    //
    //
    //   *******************  4   *************************
    //  $this->deleteFile( "books",'uploads/books/',$request->file_name);
    //  $deleted = $this->deleteFileByPath('uploads/students/file_042.pdf', 'public');
    //      // حذف ملف من المسار المحدد داخل disk (ترجع true إذا تم الحذف)
    //   *******************  4   *************************
    //
    
    //   *******************  5   *************************
            // return $this->downloadFile( "books", 'uploads/books/',$filename);
    //      // تنزيل ملف من المسار المحدد داخل disk (يعيد استجابة تحميل للعميل)
    //   *******************  5   *************************
    














    /**
     * -------------------------
     * مساعدات داخلية
     * -------------------------
     */

    /**
     * توليد اسم آمن من اسم الملف الأصلي + رقم عشوائي 000-999
     * @param UploadedFile $file
     * @return string example: my_file_042.pdf
     */
    // private function makeFilename(UploadedFile $file): string
    // {
    //     $original = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
    //     $ext = $file->getClientOriginalExtension();
    //     $safe = Str::slug($original, '_');
    //     $random = str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);
    //     return "{$safe}_{$random}.{$ext}";
    // }

    /**
     * توليد اسم الملف الأصلي كما هو (يسمح بالأسماء العربية)
     * @param UploadedFile $file
     * @return string
     */
    private function makeFilename(UploadedFile $file): string
    {
        // فقط يرجع الاسم الأصلي مع الامتداد (يسمح بالعربي)
        return $file->getClientOriginalName();
    }

    // /**
    //  * حفظ الملف على disk و folder مع ضمان عدم التكرار (يعيد اسم المسار المخزن)
    //  * @param UploadedFile $file
    //  * @param string $disk
    //  * @param string $directory
    //  * @return string stored path (مثال: uploads/students/myfile_042.pdf)
    //  */
    // private function storeEnsureUnique(UploadedFile $file, string $disk, string $directory): string
    // {
    //     // ensure directory string
    //     $directory = rtrim($directory, '/');

    //     // توليد اسم حتى لا يتكرر
    //     do {
    //         $filename = $this->makeFilename($file);
    //         $targetPath = $directory . '/' . $filename;
    //     } while (Storage::disk($disk)->exists($targetPath));

    //     $stored = $file->storeAs($directory, $filename, $disk);

    //     if (!$stored) {
    //         throw new \Exception("فشل حفظ الملف على disk [$disk] في المجلد [$directory].");
    //     }

    //     return $stored;
    // }

        /**
     * حفظ الملف على disk و folder بدون توليد اسم جديد أو رقم عشوائي
     * إذا كان الملف موجود مسبقاً سيتم استبداله
     * @param UploadedFile $file
     * @param string $disk
     * @param string $directory
     * @return string stored path (مثال: uploads/students/ملفي.pdf)
     */
    private function storeEnsureUnique(UploadedFile $file, string $disk, string $directory): string
    {
        $directory = rtrim($directory, '/');
        $filename = $this->makeFilename($file);
        $targetPath = $directory . '/' . $filename;

        // سيتم استبدال الملف إذا كان موجود مسبقاً
        $stored = $file->storeAs($directory, $filename, $disk);

        if (!$stored) {
            throw new \Exception("فشل حفظ الملف على disk [$disk] في المجلد [$directory].");
        }

        return $stored;
    }

    /**
     * التحقق من وجود profile في الكونفيج وإرجاعه
     * @param string $profile
     * @return array
     * @throws \Exception
     */
    private function getProfile(string $profile): array
    {
        $cfg = config("UploadAndDownloadFiles.profiles.{$profile}");
        if (!is_array($cfg)) {
            throw new \Exception("البروفايل ({$profile}) غير موجود في config/UploadAndDownloadFiles.php");
        }
        return $cfg;
    }

    /**
     * يساعد في بناء قاعدة Validation rules (Laravel) من allowed_extensions و max_size_mb
     * @param array $allowedExtensions array of extensions without dot e.g. ['jpg','png','pdf']
     * @param int $maxSizeMb
     * @return array validator rules array
     */
    private function buildValidationRules(array $allowedExtensions, int $maxSizeMb): array
    {
        $mimes = implode(',', $allowedExtensions);
        $maxKb = (int) ($maxSizeMb * 1024);
        return ['required', 'file', "mimes:{$mimes}", "max:{$maxKb}"];
    }

    /**
     * -------------------------
     * 1) دالة ترفع أي ملف بدون validation ولا max-size
     *    — تأخذ disk و folder و file فقط
     * -------------------------
     *
     * @param UploadedFile $file
     * @param string $disk   (مثال: 'public' أو 's3')
     * @param string $folder (مثال: 'uploads/tmp' أو 'backups/users')
     * @return string stored path داخل disk (مثال: uploads/tmp/myfile_123.pdf)
     *
     * ملاحظات:
     * - لا تقوم بأي فحص لصيغة الملف أو حجمه.
     * - تحفظ مباشرة باسم الملف الأصلي + رقم عشوائي 000-999.
     */
    public function uploadAnyDirectNoValidation(UploadedFile $file, string $disk, string $folder): string
    {
        return $this->storeEnsureUnique($file, $disk, $folder);
    }

    /**
     * -------------------------
     * 2) دالة ترفع ملف باستخدام profile من الكونفيج (تقرأ disk, directory, allowed_extensions, max_size_mb)
     *    — تدخل اسم البروفايل فقط + الملف
     * -------------------------
     *
     * @param UploadedFile $file
     * @param string $profile (مثال: 'stu' أو 'par' أو أي اسم تضعه في config)
     * @return string stored path
     *
     * تعمل:
     * - تأخذ إعدادات البروفايل من config/UploadAndDownloadFiles.php
     * - تتحقق من امتداد الملف و الحجم (مبني على max_size_mb)
     * - تحفظ الملف باسم أصلي + رقم عشوائي مع ضمان عدم التكرار
     */
    public function uploadByProfile(UploadedFile $file, string $profile): string
    {
        $cfg = $this->getProfile($profile);

        $allowed = $cfg['allowed_extensions'] ?? [];
        $maxMb = (int) ($cfg['max_size_mb'] ?? 50); // default 50 MB if not set
        $disk = $cfg['disk'] ?? config('UploadAndDownloadFiles.disk', 'public');
        $directory = $cfg['directory'] ?? ($cfg['folder'] ?? 'uploads');

        // Validation using Laravel Validator
        $rules = $this->buildValidationRules($allowed, $maxMb);
        $validator = Validator::make(['file' => $file], ['file' => $rules]);
        if ($validator->fails()) {
            throw new \Exception($validator->errors()->first('file'));
        }

        // extra byte-check (optional safety)
        $maxBytes = $maxMb * 1024 * 1024;
        if ($file->getSize() > $maxBytes) {
            throw new \Exception("حجم الملف أكبر من المسموح به ({$maxMb} MB).");
        }

        return $this->storeEnsureUnique($file, $disk, $directory);
    }

    /**
     * -------------------------
     * 3) دوال متخصصة (كل واحدة لها نسختين:)
     *    A) upload<Type>ByProfile(UploadedFile $file, string $profile)
     *       => تستخدم البروفايل لقراءة disk/folder/mimes/max
     *
     *    B) upload<Type>Direct(UploadedFile $file, string $disk, string $folder)
     *       => تستخدم disk+folder فقط، وقراءة allowed & max من الكونفيج للنوع (إذا موجود)
     *
     * ملاحظة: الدوال Direct تقرأ allowed & max من الكونفيج لذلك لا تحتاج تمريرهم يدوياً.
     * -------------------------
     */

    // ---- Images ----
    /**
     * رفع صورة باستخدام profile (profile يحوي allowed_extensions, max_size_mb, disk, directory)
     */
    public function uploadImageByProfile(UploadedFile $file, string $profile): string
    {
        return $this->uploadByProfile($file, $profile);
    }

    /**
     * رفع صورة بإدخال disk و folder فقط (يقرأ إعدادات "images" من config إن وُجد)
     */
    public function uploadImageDirect(UploadedFile $file, string $disk, string $folder): string
    {
        $cfg = config('UploadAndDownloadFiles.profiles.images', null);
        $allowed = $cfg['allowed_extensions'] ?? ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $maxMb = (int) ($cfg['max_size_mb'] ?? 10);

        // reuse uploadDirect internal validator logic
        $rules = $this->buildValidationRules($allowed, $maxMb);
        $validator = Validator::make(['file' => $file], ['file' => $rules]);
        if ($validator->fails()) {
            throw new \Exception($validator->errors()->first('file'));
        }

        return $this->storeEnsureUnique($file, $disk, $folder);
    }

    // ---- Videos ----
    public function uploadVideoByProfile(UploadedFile $file, string $profile): string
    {
        return $this->uploadByProfile($file, $profile);
    }

    public function uploadVideoDirect(UploadedFile $file, string $disk, string $folder): string
    {
        $cfg = config('UploadAndDownloadFiles.profiles.videos', null);
        $allowed = $cfg['allowed_extensions'] ?? ['mp4', 'mov', 'avi', 'mkv', 'webm'];
        $maxMb = (int) ($cfg['max_size_mb'] ?? 1000);

        $rules = $this->buildValidationRules($allowed, $maxMb);
        $validator = Validator::make(['file' => $file], ['file' => $rules]);
        if ($validator->fails()) {
            throw new \Exception($validator->errors()->first('file'));
        }

        return $this->storeEnsureUnique($file, $disk, $folder);
    }

    // ---- PDF ----
    public function uploadPdfByProfile(UploadedFile $file, string $profile): string
    {
        return $this->uploadByProfile($file, $profile);
    }

    public function uploadPdfDirect(UploadedFile $file, string $disk, string $folder): string
    {
        $cfg = config('UploadAndDownloadFiles.profiles.pdf', null);
        $allowed = $cfg['allowed_extensions'] ?? ['pdf'];
        $maxMb = (int) ($cfg['max_size_mb'] ?? 20);

        $rules = $this->buildValidationRules($allowed, $maxMb);
        $validator = Validator::make(['file' => $file], ['file' => $rules]);
        if ($validator->fails()) {
            throw new \Exception($validator->errors()->first('file'));
        }

        return $this->storeEnsureUnique($file, $disk, $folder);
    }

    // ---- Excel ----
    public function uploadExcelByProfile(UploadedFile $file, string $profile): string
    {
        return $this->uploadByProfile($file, $profile);
    }

    public function uploadExcelDirect(UploadedFile $file, string $disk, string $folder): string
    {
        $cfg = config('UploadAndDownloadFiles.profiles.excel', null);
        $allowed = $cfg['allowed_extensions'] ?? ['xls', 'xlsx', 'csv'];
        $maxMb = (int) ($cfg['max_size_mb'] ?? 10);

        $rules = $this->buildValidationRules($allowed, $maxMb);
        $validator = Validator::make(['file' => $file], ['file' => $rules]);
        if ($validator->fails()) {
            throw new \Exception($validator->errors()->first('file'));
        }

        return $this->storeEnsureUnique($file, $disk, $folder);
    }

    // ---- Word ----
    public function uploadWordByProfile(UploadedFile $file, string $profile): string
    {
        return $this->uploadByProfile($file, $profile);
    }

    public function uploadWordDirect(UploadedFile $file, string $disk, string $folder): string
    {
        $cfg = config('UploadAndDownloadFiles.profiles.word', null);
        $allowed = $cfg['allowed_extensions'] ?? ['doc', 'docx'];
        $maxMb = (int) ($cfg['max_size_mb'] ?? 10);

        $rules = $this->buildValidationRules($allowed, $maxMb);
        $validator = Validator::make(['file' => $file], ['file' => $rules]);
        if ($validator->fails()) {
            throw new \Exception($validator->errors()->first('file'));
        }

        return $this->storeEnsureUnique($file, $disk, $folder);
    }

    // ---- PowerPoint ----
    public function uploadPowerPointByProfile(UploadedFile $file, string $profile): string
    {
        return $this->uploadByProfile($file, $profile);
    }

    public function uploadPowerPointDirect(UploadedFile $file, string $disk, string $folder): string
    {
        $cfg = config('UploadAndDownloadFiles.profiles.powerpoint', null);
        $allowed = $cfg['allowed_extensions'] ?? ['ppt', 'pptx'];
        $maxMb = (int) ($cfg['max_size_mb'] ?? 20);

        $rules = $this->buildValidationRules($allowed, $maxMb);
        $validator = Validator::make(['file' => $file], ['file' => $rules]);
        if ($validator->fails()) {
            throw new \Exception($validator->errors()->first('file'));
        }

        return $this->storeEnsureUnique($file, $disk, $folder);
    }

    

    public function uploadFileDirect(UploadedFile $file, string $disk, string $folder): string
    {
        // Default: accept any extension but still use safe save (no validation)
        return $this->storeEnsureUnique($file, $disk, $folder);
    }

    /**
     * -------------------------
     * 4) حذف و تنزيل بالمسار
     * -------------------------
     */

    /**
     * حذف ملف داخل disk عبر المسار
     * @param string $path (مثال: uploads/students/file_042.pdf)
     * @param string|null $disk (إذا لم يُمرر يأخذ الافتراضي من config('UploadAndDownloadFiles.disk'))
     * @return bool true إذا حُذف، false إذا لم يكن موجوداً
     */
    public function deleteFileByPath(string $path, ?string $disk = null): bool
    {
        $disk = $disk ?? config('UploadAndDownloadFiles.disk', 'public');
        return Storage::disk($disk)->exists($path) ? Storage::disk($disk)->delete($path) : false;
    }

    /**
     * تنزيل ملف عبر المسار (سيُعرض للعميل باسم basename(path) فقط)
     * @param string $path
     * @param string|null $disk
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     * @throws \Exception if file not exists
     */
    // public function downloadFileByPath(string $path, ?string $disk = null)
    // {
    //     $disk = $disk ?? config('UploadAndDownloadFiles.disk', 'public');

    //     if (!Storage::disk($disk)->exists($path)) {
    //         throw new \Exception("الملف غير موجود: {$path}");
    //     }

    //     return Storage::disk($disk)->download($path, basename($path));
    // }


      /**
     * حذف ملف من ديسك وفولدر واسم ملف
     * @param string $disk
     * @param string $folder
     * @param string $filename
     * @return bool
     */
    public function deleteFile(string $disk, string $folder, string $filename): bool
    {
        $path = rtrim($folder, '/') . '/' . $filename;
        return \Storage::disk($disk)->exists($path) ? \Storage::disk($disk)->delete($path) : false;
    }

    /**
     * تنزيل ملف من ديسك وفولدر واسم ملف
     * @param string $disk
     * @param string $folder
     * @param string $filename
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     * @throws \Exception
     */
    public function downloadFile(string $disk, string $folder, string $filename)
    {
        $path = rtrim($folder, '/') . '/' . $filename;
        if (!\Storage::disk($disk)->exists($path)) {
            throw new \Exception("الملف غير موجود: {$path}");
        }
        return \Storage::disk($disk)->download($path, $filename);
    }
}







