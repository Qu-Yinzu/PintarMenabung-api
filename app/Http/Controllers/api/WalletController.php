<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WalletController extends Controller
{
    public function index(Request $request)
    {
        $wallets = Wallet::where('user_id', $request->user()->id)
            ->with('currency')
            ->get()
            // PERHATIKAN BAGIAN INI: Ganti angka 0 menjadi $w->balance
            ->map(fn($w) => array_merge($w->toArray(), [
                'currency_code' => $w->currency->code,
                'balance' => $w->balance
            ]));

        return $this->successResponse(['wallets' => $wallets], 'Get all wallets successful', 200);
    }

    public function show(Request $request, $id)
    {
        $wallet = Wallet::where('id', $id)->with('currency')->first();
        if (!$wallet) return $this->errorResponse('Not found', 404);
        if ($wallet->user_id !== $request->user()->id) return $this->errorResponse('Forbidden access', 403);

        $data = array_merge($wallet->toArray(), [
            'currency_code' => $wallet->currency->code,
            'balance' => $wallet->balance
        ]);
        return $this->successResponse($data, 'Get detail wallet successful', 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'currency_code' => 'required|exists:currencies,code',
        ]);
        if ($validator->fails()) return $this->errorResponse('Invalid field', 422, $validator->errors());

        $currency = Currency::where('code', $request->currency_code)->first();
        $wallet = Wallet::create([
            'user_id' => $request->user()->id,
            'currency_id' => $currency->id,
            'name' => $request->name
        ]);

        $response = array_merge($wallet->toArray(), ['currency_code' => $currency->code]);
        return $this->successResponse($response, 'Wallet added successful', 201);
    }

    public function update(Request $request, $id)
    {
        $wallet = Wallet::find($id);
        if (!$wallet) return $this->errorResponse('Not found', 404);
        if ($wallet->user_id !== $request->user()->id) return $this->errorResponse('Forbidden access', 403);

        $wallet->update(['name' => $request->name]);
        $response = array_merge($wallet->toArray(), ['currency_code' => $wallet->currency->code]);
        return $this->successResponse($response, 'Wallet updated successful', 200);
    }

    public function destroy(Request $request, $id)
    {
        $wallet = Wallet::find($id);
        if (!$wallet) return $this->errorResponse('Not found', 404);
        if ($wallet->user_id !== $request->user()->id) return $this->errorResponse('Forbidden access', 403);

        $responseData = array_merge($wallet->toArray(), ['currency_code' => $wallet->currency->code]);

        $wallet->delete();
        return $this->successResponse($responseData, 'Wallet deleted successful', 200);
    }
}
