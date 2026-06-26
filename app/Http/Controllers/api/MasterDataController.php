<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Currency;

class MasterDataController extends Controller
{
    public function getCurrencies()
    {
        $currencies = Currency::all();

        return $this->successResponse(
            ['currencies' => $currencies],
            'Get all currencies successful',
            200
        );
    }
    public function getCategories()
    {
        $categories = Category::all();

        return $this->successResponse(
            ['categories' => $categories],
            'Get all categories successful',
            200
        );
    }
}
