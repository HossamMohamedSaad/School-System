<?php

namespace App\Http\Controllers\sections;


use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSections; 
use App\Models\Grade; 
use App\Models\section; 
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Classroom; 
use App\Models\teacher; 
// use Exception;

class SectionController extends Controller
{
    
  public function index()
  {
    
      $Grades = Grade::with(['sections'])->get();
      $list_Grades = Grade::all();
      $teachers = teacher::all();

      return view('pages.sections.section',compact('list_Grades','Grades',"teachers"));
  }

  
   public function store(StoreSections $request)
  {

    try {

      $validated = $request->validated();
      $Sections = new Section();
      $Sections->name_section = ['ar' => $request->Name_Section_Ar, 'en' => $request->Name_Section_En];
      $Sections->grade_id = $request->Grade_id;
      $Sections->class_id = $request->Class_id;
      $Sections->status = 1;
      $Sections->save();
      $Sections->teachers()->attach($request->teacher_id);
      toastr()->success(trans('messages.success'));

      return redirect()->route('section.index');
  }

  catch (\Exception $e){
      return redirect()->back()->withErrors(['error' => $e->getMessage()]);
  }

  }


  
  public function update(StoreSections $request)
  {

    try {
      $validated = $request->validated();
      $Sections = Section::findOrFail($request->id);

      $Sections->name_section = ['ar' => $request->Name_Section_Ar, 'en' => $request->Name_Section_En];
      $Sections->grade_id = $request->Grade_id;
      $Sections->class_id = $request->Class_id;

      if(isset($request->Status)) {
        $Sections->status = 1;
      } else {
        $Sections->status = 2;
      }


       // update pivot tABLE
        if (isset($request->teacher_id)) {
            $Sections->teachers()->sync($request->teacher_id);
        } 
        else {
            $Sections->teachers()->sync(array());
         }


      $Sections->save();
      toastr()->success(trans('messages.Update'));

      return redirect()->route('section.index');
  }
  catch(\Exception $e) {
      return redirect()->back()->withErrors(['error' => $e->getMessage()]);
  }

  }

  
  public function destroy(request $request)
  {

    Section::findOrFail($request->id)->delete();
    toastr()->error(trans('messages.Delete'));
    return redirect()->route('section.index');

  }
  
  
 public function getclasses($id)
    {
        $list_classes = Classroom::where("Grade_id", $id)->pluck("Name_Class", "id");

        return $list_classes;
    }

}
