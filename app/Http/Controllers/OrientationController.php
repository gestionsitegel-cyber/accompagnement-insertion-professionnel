<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrientationController extends Controller
{
    public function create()
    {
        return view('pages.orientation.index');
    }

}