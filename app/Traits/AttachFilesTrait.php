<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait AttachFilesTrait
{
    public function uploadFile($request,$name,$folder=null)
    {
        $file_name = $request->file($name)->getClientOriginalName();
        $request->file($name)->storeAs('attachments/',$folder.'/'.$file_name,'upload_attachments');

    }

    public function deleteFile($name)
    {
        $exists = Storage::disk('upload_attachments')->exists('attachments/library/'.$name);

        if($exists)
        {
            Storage::disk('upload_attachments')->delete('attachments/library/'.$name);
        }
    }
    public function deleteFile2($name, $disk, $path)
    {
        $exists = Storage::disk($disk)->exists($path.'/'.$name);

        if($exists)
        {
            Storage::disk($disk)->delete($path.'/'.$name);
        }
    }
}
