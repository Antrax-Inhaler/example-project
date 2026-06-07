<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\UserFinance\Contracts\Repositories\IUserFinanceRepository;
use Illuminate\Http\JsonResponse;

class UserFinanceController extends Controller
{
    private IUserFinanceRepository $userFinanceRepository;
    
    public function __construct(IUserFinanceRepository $userFinanceRepository)
    {
        $this->userFinanceRepository = $userFinanceRepository;
    }
    
    public function getByUserId(int $userId): JsonResponse
    {
        $userFinance = $this->userFinanceRepository->getByUserId($userId);
        
        if (!$userFinance) {
            return response()->json(['error' => 'User finance not found'], 404);
        }
        
        return response()->json($userFinance);
    }
}