<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Project};
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Events\{FormContact};

class ContactController extends Controller
{
    public function index()
    {
        $othercategories = Project::query()
            ->where('status', 1)
            ->orderBy('created_at','desc')
            ->limit(5)
            ->get();

        return view('contacte', compact('othercategories'));
    }
    public function send(Request $request)
    {
      
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required',
            'accept-pp' => 'required'
        ]);


       
        event(new FormContact($request));
      
        return back()->with('success', __('general.formsended'));
    }
}
