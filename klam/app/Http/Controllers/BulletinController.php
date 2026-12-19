<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bulletin;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class BulletinController extends Controller
{
    public function index(Request $request)
    {
        $bulletins = Bulletin::query()
            ->select(['id', 'slug', 'name', 'text', 'imagecover', 'published_at', 'status'])
            ->where('status', 1)
            ->orderBy('published_at', 'desc')
            ->paginate(6);
        
        return view('news', compact('bulletins'));
    }
   
    public function detail($slug)
    {
        $bulletin = Bulletin::query()
            ->where([
                ['slug->'.LaravelLocalization::getCurrentLocale(), $slug],
                ['status', 1]
            ])
            ->firstOrFail();

        return view('single-new', compact('bulletin'));
    }
}
