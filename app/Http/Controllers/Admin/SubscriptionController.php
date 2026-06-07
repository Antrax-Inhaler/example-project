<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class SubscriptionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->input('perPage', 15);
        $page = (int) $request->input('page', 1);
        
        $subscriptions = Subscription::orderBy('id', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);
        
        return response()->json([
            'error' => false,
            'success' => true,
            'data' => $subscriptions->items(),
            'meta' => [
                'pagination' => [
                    'total' => $subscriptions->total(),
                    'perPage' => $subscriptions->perPage(),
                    'currentPage' => $subscriptions->currentPage(),
                    'lastPage' => $subscriptions->lastPage(),
                    'from' => $subscriptions->firstItem(),
                    'to' => $subscriptions->lastItem()
                ]
            ]
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $inputData = $request->input('body', $request->all());
        
        $validator = Validator::make($inputData, [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'interval' => 'required|string|in:monthly,yearly,quarterly',
            'description' => 'nullable|string',
            'active' => 'sometimes|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => true,
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $subscription = Subscription::create($validator->validated());
            
            return response()->json([
                'error' => false,
                'success' => true,
                'message' => 'Subscription created successfully',
                'data' => $subscription
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'success' => false,
                'message' => 'Failed to create subscription: ' . $e->getMessage()
            ], 500);
        }
    }

public function show(int $id): JsonResponse
{
    try {
        $subscription = Subscription::findOrFail($id);
        return response()->json([
            'error' => false,
            'success' => true,
            'data' => $subscription
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => true,
            'success' => false,
            'message' => 'Subscription not found',
            'code' => 'NOT_FOUND'
        ], 404);
    }
}
    public function update(Request $request, int $id): JsonResponse
    {
        $inputData = $request->input('body', $request->all());
        
        $validator = Validator::make($inputData, [
            'name' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'currency' => 'sometimes|required|string|size:3',
            'interval' => 'sometimes|required|string|in:monthly,yearly,quarterly',
            'description' => 'nullable|string',
            'active' => 'sometimes|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => true,
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $subscription = Subscription::findOrFail($id);
            $subscription->update($validator->validated());
            
            return response()->json([
                'error' => false,
                'success' => true,
                'message' => 'Subscription updated successfully',
                'data' => $subscription
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'success' => false,
                'message' => 'Failed to update subscription: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $subscription = Subscription::findOrFail($id);
            $subscription->delete();
            
            return response()->json([
                'error' => false,
                'success' => true,
                'message' => 'Subscription deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'success' => false,
                'message' => 'Failed to delete subscription: ' . $e->getMessage()
            ], 500);
        }
    }

    public function search(Request $request, string $keywords): JsonResponse
    {
        try {
            $perPage = (int) $request->input('perPage', 15);
            $page = (int) $request->input('page', 1);
            
            $subscriptions = Subscription::where('name', 'like', "%{$keywords}%")
                ->orWhere('description', 'like', "%{$keywords}%")
                ->orderBy('id', 'desc')
                ->paginate($perPage, ['*'], 'page', $page);
                
            return response()->json([
                'error' => false,
                'success' => true,
                'data' => $subscriptions->items(),
                'meta' => [
                    'pagination' => [
                        'total' => $subscriptions->total(),
                        'perPage' => $subscriptions->perPage(),
                        'currentPage' => $subscriptions->currentPage(),
                        'lastPage' => $subscriptions->lastPage()
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'success' => false,
                'message' => 'Search failed: ' . $e->getMessage()
            ], 500);
        }
    }
}