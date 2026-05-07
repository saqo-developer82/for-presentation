<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class TestingController extends Controller
{
    //
    /**
     * Get the cards available for the request.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
    */
    public function cards(Request $request)
    {
       return [];
    }

    public function users()
    {
        return User::all();
    }
}
