<?php

namespace App\Repository;
interface studentRepositoryInterface{

    public function Get_Student();

    public function Edit_Student($id);

    public function Upload_attachment($request);

    public function Download_attachment($studentsname, $filename);

     public function Delete_attachment($request);


     public function Update_Student($request);

     public function Show_Student($id);


     public function Delete_Student($request);

    // Get Add Form Student
    public function Create_Student();

    // Get classrooms
    public function Get_classrooms($id);

    //Get Sections
    public function Get_Sections($id);

    //Store_Student
    public function Store_Student( $request);





}