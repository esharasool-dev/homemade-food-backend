<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Faq;

class FaqController extends Controller
{
    // ! Get all FAQs
    public function index()
    {
        $faqs = Faq::select(
            'id',
            'question',
            'answer'
        )
        ->orderBy('id')
        ->get();

        return response()->json([
            'data' => $faqs
        ]);
    }
}