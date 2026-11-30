<?php

namespace App\Http\Controllers;

use App\Enums\BusinessStatus;
use App\Models\Business;
use Illuminate\View\View;

class BusinessController extends Controller
{
    public function show(Business $business): View
    {
        abort_unless($business->status === BusinessStatus::PUBLISHED, 404);

        $business->load('category');

        return view('guide.show', [
            'business' => $business,
        ]);
    }
}
