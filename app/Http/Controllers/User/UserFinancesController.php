<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Modules\UserFinance\Contracts\Repositories\IUserFinanceRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class UserFinancesController extends Controller
{
    private IUserFinanceRepository $userFinanceRepository;
    
    public function __construct(IUserFinanceRepository $userFinanceRepository)
    {
        $this->userFinanceRepository = $userFinanceRepository;
    }
    
    public function getByCurrentUser(): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $userFinance = $this->userFinanceRepository->getByUserId($user->id);
        
        if (!$userFinance) {
            return response()->json(['error' => 'User finance not found'], 404);
        }
        
        return response()->json($userFinance);
    }
}