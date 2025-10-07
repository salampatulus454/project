<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\latest_post;
use App\Models\galeri_post;
use App\Models\foto_post;
use App\Models\sugges_post;

class LatestPostController extends Controller
{
    public function index()
    {
        $latest_Posts=latest_post::all();
        $galeri_Posts=galeri_post::all();
        $foto_Posts=foto_post::all();
        $sugges_Posts=sugges_post::all();
        return view('index', compact('latest_Posts', 'galeri_Posts', 'foto_Posts', 'sugges_Posts'));
    }

}
