<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotel;

class HotelController extends Controller
{
    public function index()
    {
    $hotels=Hotel::with('detail')->get();
    return view('hotel', compact(['hotels']));
    }

    public function show($id)
    {
        $hotel = Hotel::findOrFail($id);

        // Ambil 4 hotel lain selain yang sedang dibuka
        $nearbyHotels = Hotel::where('id', '!=', $hotel->id)->limit(4)->get();

        return view('detail', compact('hotel', 'nearbyHotels'));
    }
}
