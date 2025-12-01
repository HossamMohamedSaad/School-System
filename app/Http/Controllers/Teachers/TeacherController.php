<?php

namespace App\Http\Controllers\Teachers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Http\Requests\storeTeacher;

use App\Models\Gender;
use App\Models\Specialization;
use App\Models\Teacher;
use App\Repository\TeacherRepositoryInterface;



class TeacherController extends Controller
{

        protected $Teacher;

    public function __construct(TeacherRepositoryInterface $Teacher)
    {
        $this->Teacher = $Teacher;
    }


    public function index()
  {
    $Teachers= $this->Teacher->getAllTeachers();
    return view("pages.Teachers.Teacher" , compact("Teachers"));

  }

  
   public function store(storeTeacher $request)
  {

    try {
      
      return $this->Teacher->StoreTeachers($request);
      
  }

  catch (\Exception $e){
      return redirect()->back()->withErrors(['error' => $e->getMessage()]);
  }

  }


  
  public function update(Request $request)
  {

    try {
       return $this->Teacher->UpdateTeachers($request);
     
  }
  catch(\Exception $e) {
      return redirect()->back()->withErrors(['error' => $e->getMessage()]);
  }

  }

  
  public function destroy(request $request)
  {

    return $this->Teacher->DeleteTeachers($request);

  }
  public function create()
  {

      $genders = $this->Teacher->GetGender();
      $specializations = $this ->Teacher->Getspecialization();
      return view("pages.Teachers.create", compact("specializations","genders"));

  }
  public function edit($id)
  {
        $Teachers = $this->Teacher->editTeachers($id);
        $specializations = $this->Teacher->Getspecialization();
        $genders = $this->Teacher->GetGender();
        return view('pages.Teachers.edit',compact('Teachers','specializations','genders'));

   

  }
  
  

}
