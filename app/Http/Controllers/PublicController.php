<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Gallery;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $latestProjects = Project::where('status', 'published')
            ->orderBy('start_date', 'desc')
            ->take(3)
            ->get();

        $galleryCount = Gallery::count();

        return view('public.home', compact('latestProjects', 'galleryCount'));
    }

}
