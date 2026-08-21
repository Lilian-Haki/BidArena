<?php

namespace App\Http\Controllers;

use App\Models\Listings;
use Illuminate\Http\Request;

class Property extends Controller
{
    public function index()
    {
        $upcomingListings = Listings::query()->where('status', 'upcoming')->get();

        return view('properties.index', compact('upcomingListings'));
    }
}
