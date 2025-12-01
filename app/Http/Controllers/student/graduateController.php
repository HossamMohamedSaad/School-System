<?php

namespace App\Http\Controllers\student;


use App\Http\Controllers\Controller;
use App\Repository\gradRepositoryInterface;


use Illuminate\Http\Request;

class graduateController extends Controller
{
    protected $Graduated;
    public function __construct(gradRepositoryInterface $Graduated)
    {
        $this->Graduated = $Graduated;
    }

    public function index()
    {
       return $this->Graduated->index();
    }

    public function create()
    {
        return $this->Graduated->create();
    }

    public function store(Request $request)
    {
        return $this->Graduated->SoftDelete($request);
    }
    public function storeone(Request $request)
    {
        return $this->Graduated->SoftDeleteone($request);
    }

    public function update(Request $request)
    {
        return $this->Graduated->ReturnData($request);
    }

    public function destroy(Request $request)
    {
       return $this->Graduated->destroy($request);
    }


}
