<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function summaryByCategory(Request $request, $type)
    {
        $validTypes = ['income', 'expense'];
        $type = strtolower($type);

        if (!in_array($type, $validTypes)) {
            return $this->errorResponse('Invalid report type', 400);
        }

        $dbType = strtoupper($type);

        $summary = Transaction::whereHas('wallet', function($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->whereHas('category', function($query) use ($dbType) {
                $query->where('type', $dbType);
            })
            ->with('category')
            ->selectRaw('category_id, SUM(amount) as total_amount')
            ->groupBy('category_id')
            ->get()
            ->map(function ($transaction) {
                return [
                    'category' => $transaction->category,
                    'amount' => (int) $transaction->total_amount
                ];
            });

        $message = "Get summary by {$type} category successful";

        return $this->successResponse(['summary' => $summary], $message, 200);
    }
}
