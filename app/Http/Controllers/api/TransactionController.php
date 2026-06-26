<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = Transaction::whereHas('wallet', function($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->with(['wallet', 'category'])->get();

        return $this->successResponse(['transactions' => $transactions], 'Get transactions successful');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'wallet_id' => 'required|exists:wallets,id',
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric',
            'note' => 'string',
            'date' => 'required|date',
        ]);

        if ($validator->fails()) return $this->errorResponse('Invalid field', 422, $validator->errors());

        $wallet = Wallet::where('id', $request->wallet_id)->where('user_id', $request->user()->id)->first();
        if (!$wallet) return $this->errorResponse('Forbidden access', 403);

        $transaction = Transaction::create($request->all());

        return $this->successResponse($transaction, 'Transaction added successfully', 201);
    }

    public function destroy($id)
    {
        $transaction = Transaction::find($id);
        if (!$transaction) return $this->errorResponse('Transaction not found', 404);

        $responseData = $transaction->load(['wallet', 'category'])->toArray();

        $transaction->delete();
        return $this->successResponse($responseData, 'Transaction deleted successfully', 200);
    }
}
