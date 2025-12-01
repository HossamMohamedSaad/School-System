<?php

namespace App\Http\Controllers\student;


use App\Http\Controllers\Controller;
use App\Models\student;
use App\Http\Requests\StorestudentRequest;
use App\Http\Requests\UpdatestudentRequest;
use App\Repository\studentRepositoryInterface;
use App\Models\Grade; 
use App\Models\image; 
use Illuminate\Support\Facades\Hash;
use App\Models\section; 
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Classroom; 
use App\Models\teacher;

class StudentController extends Controller
{
   
    protected $student;

    public function __construct(studentRepositoryInterface $student)
    {
        $this->student = $student;
    }
    public function index()
    {
        return $this->student->Get_Student();
    }


    public function create()
    {
        return $this->student->Create_Student();
    }
    public function Upload_attachment(Request $request)
    {
       
        return $this->student->Upload_attachment($request);
    }

    
    public function store(StorestudentRequest $request)
    
    {
        // $this->student->Store_Student($request);


            $students = new student();
            $students->name = ['en' => $request->name_en, 'ar' => $request->name_ar];
            $students->email = $request->email;
            $students->password = Hash::make($request->password);
            $students->gender_id = $request->gender_id;
            $students->nationalitie_id = $request->nationalitie_id;
            $students->blood_id = $request->blood_id;
            $students->Date_Birth = $request->Date_Birth;
            $students->Grade_id = $request->Grade_id;
            $students->Classroom_id = $request->Classroom_id;
            $students->section_id = $request->section_id;
            $students->parent_id = $request->parent_id;
            $students->academic_year = $request->academic_year;
            $students->save();


            if($request->hasfile('photos'))
            {
                foreach($request->file('photos') as $file)
                {
                    $name = $file->getClientOriginalName();
                    $file->storeAs('attachments/students/'.$students->name, $file->getClientOriginalName(),'upload_attachments');

                    // insert in image_table
                    $images= new image();
                    $images->filename=$name;
                    $images->imagable_id= $students->id;
                    $images->imagable_type = 'App\Models\student';
                    $images->save();
                }
            }



            toastr()->success(trans('messages.success'));
            return redirect()->route('student.create'); 
           }

    
    public function show($id)
    {
        return $this->student->Show_Student($id);
    }

    
    public function edit( $id)
    {
       return $this->student->Edit_Student($id);
    }

   
    public function update(StorestudentRequest $request)
    {
        return $this->student->Update_Student($request);
    }

    
    public function destroy(Request $request)
    {
        return $this->student->Delete_Student($request);
    }
     public function Get_classrooms($id)
    {
       return $this->student->Get_classrooms($id);
    }

    public function Get_Sections($id)
    {
        return $this->student->Get_Sections($id);
    }
    public function Download_attachment($studentsname, $filename)
    {
        return $this->student->Download_attachment($studentsname,$filename);
    }
    public function Delete_attachment(Request $request)
    {
        return $this->student->Delete_attachment($request);

    }
}
