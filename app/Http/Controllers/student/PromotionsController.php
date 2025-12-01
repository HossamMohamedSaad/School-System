<?php

namespace App\Http\Controllers\student;


use App\Http\Controllers\Controller;



use App\Repository\promotionRepositoryInterface;
use Illuminate\Http\Request;

class PromotionsController extends Controller
{
    protected $Promotion;
    public function __construct(promotionRepositoryInterface $Promotion)
    {
        $this->Promotion = $Promotion;
    }

    public function index()
    {
        return $this->Promotion->index();
    }

    public function create()
    {
        return $this->Promotion->create();
    }
    
    
    public function store(Request $request)
    {
        return $this->Promotion->store($request);
       
    }
    public function destroy(Request $request)
    {
        return $this->Promotion->destroy($request);
       
    }
}
