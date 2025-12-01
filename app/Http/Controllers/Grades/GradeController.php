<?php

namespace App\Http\Controllers\Grades;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGrades;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Grade; // Ensure to import the Grade model
use App\Models\Classroom; // Ensure to import the Classrooms model

class GradeController extends Controller
{


  public function index()
  {
    $grades = Grade::all();
    return view("pages.Grades.index", compact("grades"));
  }


  public function create()
  {

  }

  /**
   * Store a newly created resource in storage.
   *
   * 
   */
  public function store(StoreGrades $request)
  {

    // Check if the grade already exists
    if (Grade::where("Name->ar", $request->Name)->orWhere("Name->en", $request->Name_en)->exists()) {
      toastr()->error("This grade already exists");
      return redirect()->back()->withErrors("This grade already exists");
    }

    // Validate the request data
    $validatedData = $request->validated();

    // Create a new Grade instance and save it
    $Grade = new Grade();
    $Grade->Name = ['en' => $request->Name_en, 'ar' => $request->Name];
    $Grade->Notes = $request->Notes;
    $Grade->save();

    // Flash a success message and redirect
    toastr()->success("the data saved");

    // Redirect to the grades index page
    return redirect()->route("grades.index");

  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * 
   */
  public function show($id)
  {

  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * 
   */
  public function edit($id)
  {

  }

  /**
   * Update the specified resource in storage.
   *
   * 
   */
  public function update(StoreGrades $request)
  {
    // Check if the grade already exists
    if (Grade::where("Name->ar", $request->Name)->orWhere("Name->en", $request->Name_en)->exists()) {
      toastr()->error("This grade already exists");
      return redirect()->back()->withErrors("This grade already exists");
    }
    $validatedData = $request->validated();
    $Grade = Grade::findOrFail($request->id);
    $Grade->Name = ['en' => $request->Name_en, 'ar' => $request->Name];
    $Grade->Notes = $request->Notes;
    $Grade->save();

    toastr()->success("the data updated");
    return redirect()->route("grades.index");

  }


  public function destroy(Request $request)
  {
    // $Grade =  Grade::findOrFail($request->id)->delete();
    // toastr()->error("the data deleted");
    // return redirect()->route("grades.index");

    $my_class = Classroom::where("Grade_id", $request->id)->get();
    // dd($my_class);
    if ($my_class-> count() == 0) {
      $Grade = Grade::findOrFail($request->id)->delete();
      toastr()->error("the data deleted");
      return redirect()->route("grades.index");
    } else {
      toastr()->error("You cannot delete this grade because it has associated classrooms.");
      return redirect()->route("grades.index");
    }


  }

}

?>