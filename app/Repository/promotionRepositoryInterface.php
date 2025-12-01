<?php

namespace App\Repository;
interface promotionRepositoryInterface{

  
public function index();

public function create();
public function store($request);

public function destroy($request);


}