<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\UploadAndDownloadFiles;
use App\Models\setting;

class SettingController extends Controller
{
    use UploadAndDownloadFiles;

    public function index ()
    {
        $settings = setting::all();
        foreach($settings as $x )
        {
            
            $key[] = $x->key;
            $value[] = $x->value;
        }
        for($i =0;$i<count($settings) ;$i++)
        {
            $setting[$key[$i]] =   $value[$i] ;
        }
        // return $setting;
        return view('pages.setting.index', ['setting' => $setting]);    }
    public function update (request $request)
    {

        if($request->hasFile('logo')) {
            $logo_name = $request->file('logo')->getClientOriginalName();
            $x= setting::where('key', 'logo')->get();
            foreach($x as $y)
            {
                $name = $y->value;
            }
            // return $name;
            $this->deleteFile( "public",'uploads/logo/',$name);
            Setting::where('key', 'logo')->update(['value' => $logo_name]);
            $path = $this->uploadFileDirect($request->file('logo'), 'public', 'uploads/logo');
        }
        // try{
            $info = $request->except('_token', '_method', 'logo');
            foreach ($info as $key=> $value){
                Setting::where('key', $key)->update(['value' => $value]);
            }




            toastr()->success(trans('messages.Update'));
            return back();
        // }
        // catch (\Exception $e){

        //     return redirect()->back()->with(['error' => $e->getMessage()]);
        // }
    }

    
}
