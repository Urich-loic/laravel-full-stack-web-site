<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\MultiPics;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    //
    public function index()
    {
        $abouts = About::latest()->paginate(5);
        return view('admin.about.index', compact('abouts'));
    }

    public function createAbout(Request $request)
    {
        return view('admin.about.create');
    }

    public function storeAbout(Request $request)
    {
        // dd($request);
        $request->validate(
            [
                'title' => 'required|min:5',
                'short_description' => 'required|min:10',
                'long_description' => 'required|min:20'
            ],
            [
                'title' => 'The title is required and must be aleast 5 charaters',
                'short_description' => 'The short description is required and must be aleast 5 charaters',
                'long_description' => 'The long description description is required and must be aleast 20 charaters'
            ]
        );

        About::insert([
            'title' => $request->title,
            'short_description' => $request->short_description,
            'long_description' => $request->long_description,
            'created_at' => Carbon::now(),
        ]);

        return redirect()->route('index')->with('message', 'About created successfully');
    }

    public function editAbout(Request $request, $id)
    {
        $about = About::findOrFail($id);
        return view('admin.about.edit', compact('about'));
    }

    public function PosteditAbout(Request $request, $id)
    {

        // dd($request);
        $request->validate(
            [
                'title' => 'required|min:5',
                'short_description' => 'required|min:10',
                'long_description' => 'required|min:20'
            ],
            [
                'title' => 'The title is required and must be aleast 5 charaters',
                'short_description' => 'The short description is required and must be aleast 5 charaters',
                'long_description' => 'The long description is required and must be aleast 20 charaters'
            ]
        );

        About::findOrFail($id)->update([
            'title' => $request->title,
            'short_description' => $request->short_description,
            'long_description' => $request->long_description,
            'created_at' => Carbon::now(),
        ]);


        return redirect()->route('index')->with('message', 'About updated successfully');
    }



    public function deleteAbout(Request $request, $id)
    {

        $about = About::findOrFail($id);
        $about->delete();
        return redirect()->route('index')->with('message', 'About deleted successfully');
    }


    // portfolio controller

    public function getPorfolio(){
        $multi_pics = MultiPics::all();
        return view('front.portfolio.index',compact('multi_pics'));
    }
}
