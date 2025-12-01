<?php

namespace App\Repository;
use App\Models\Gender;
use App\Models\Specialization;
use App\Models\Teacher;
use App\Models\Classroom;
use App\Models\section;
use App\Models\student;
use App\Models\type_blood;
use App\Models\nationality;
use App\Models\my_parent;
use App\Models\Grade;
use App\Models\image;
use App\Models\promotion;
use Illuminate\Support\Facades\Hash;
use Exception;
use Storage;
use DB;




class gradRepository implements gradRepositoryInterface{




public function index()
    {
        $students = Student::onlyTrashed()->get();
        return view('pages.student.Graduated.index',compact('students'));
    }

    public function create()
    {
        $Grades = Grade::all();
        return view('pages.student.Graduated.create',compact('Grades'));
    }

    public function SoftDelete($request)
    {
        $students = student::where('Grade_id',$request->Grade_id)->where('Classroom_id',$request->Classroom_id)->where('section_id',$request->section_id)->get();

        if($students->count() < 1){
            return redirect()->back()->with('error_Graduated', __('لاتوجد بيانات في جدول الطلاب'));
        }

        foreach ($students as $student){
            student::where('id', $student->id)->Delete();
            // $ids = explode(',',$student->id);
            // student::whereIn('id', $ids)->Delete();
        }

        toastr()->success(trans('messages.success'));
        return redirect()->route('graduate.index');
    }


    public function SoftDeleteone($request)
    {
        
    }

    public function ReturnData($request)
    {
        student::onlyTrashed()->where('id', $request->id)->first()->restore();
        toastr()->success(trans('messages.success'));
        return redirect()->back();
    }

    public function destroy($request)
    {
        student::onlyTrashed()->where('id', $request->id)->first()->forceDelete();
        toastr()->error(trans('messages.Delete'));
        return redirect()->back();
    }


}