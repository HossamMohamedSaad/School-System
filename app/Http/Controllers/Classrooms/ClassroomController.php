<?php 

namespace App\Http\Controllers\Classrooms;


use App\Http\Controllers\Controller;
// use App\Http\Requests\StoreGrades;
use App\Models\Grade; 
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Classroom; // Ensure to import the Grade model
use App\Http\Requests\update_classrooms; // Ensure to import the update_classrooms request




class ClassroomController extends Controller 
{

  
  public function index()
  {
    // $My_Classes = Classroom::all();
    // $grades = Grade::all(); 
    // return view("pages.My_Classes.My_Classes", compact("My_Classes","grades"));
    
      $My_Classes = Classroom::with('Grades')->get();
      $Grades = Grade::all();
      // dd($My_Classes);
      return view('pages.My_Classes.My_Classes',compact('My_Classes','Grades'));
  }

  
  public function create()
  {
    
  }

  
  public function store(Request $request)
  {
    $request->validate([
        'List_Classes.*.Name' => 'required|string',
        'List_Classes.*.Name_class_en' => 'required|string',
        'List_Classes.*.Grade_id' => 'required|exists:grades,id',
    ], [
        'List_Classes.*.Name.required' => trans('My_Classes_trans.name_req'),
        'List_Classes.*.Name.string' => trans('My_Classes_trans.name_str'),
        'List_Classes.*.Name_class_en.required' => trans('My_Classes_trans.name_req'),
        'List_Classes.*.Name_class_en.string' => trans('My_Classes_trans.name_str'),
        'List_Classes.*.Grade_id.required' => trans('My_Classes_trans.gr_req'),
        'List_Classes.*.Grade_id.exists' => trans('My_Classes_trans.gr_ex'),
    ]);

    // dd($request->List_Classes);
    foreach ($request->List_Classes as $item) {
        $classroom = new Classroom();
        $classroom->Name_Class = ['ar' => $item['Name'], 'en' => $item['Name_class_en']];
        $classroom->Grade_id = $item['Grade_id'];
        $classroom->save();
    }

    toastr()->success("the data saved");
    // Redirect to the My Classes index page
    return redirect()->route("classrooms.index");
    

  }

  
  public function show($id)
  {
    
  }

  public function edit($id)
  {
    
  }

  public function update(update_classrooms $request)
  {
    // Validate the request data
    $validatedData = $request->validated();

    // Find the classroom by ID
    $classroom = Classroom::findOrFail($request->id);

    // Update the classroom details
    $classroom->Name_Class = ['ar' => $request->Name, 'en' => $request->Name_en];
    $classroom->Grade_id = $request->Grade_id;
    $classroom->save();

    toastr()->success("the data updated");

    // Redirect to the My Classes index page
    return redirect()->route("classrooms.index");
  }
  

  
  public function destroy(Request $request)
  {
    $classroom = Classroom::findOrFail($request->id)->delete();
    toastr()->success("the data Deleted");

    // Redirect to the My Classes index page
    return redirect()->route("classrooms.index");
    
  }

  public function destroy_all(Request $request)
  {
    $my_arr = explode(',', $request->delete_all_id);
    Classroom::whereIn('id', $my_arr)->delete();
    toastr()->success("the data Deleted");
    return redirect()->route("classrooms.index");
    
  }

  public function filter(Request $request)
  {
    $Grades = Grade::all();
    $search = Classroom::select("*")-> where("Grade_id" , $request->Grade_id)->get();

          return view('pages.My_Classes.My_Classes',compact('search','Grades' ));

  }

  
  
}

?>