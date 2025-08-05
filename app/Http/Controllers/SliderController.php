<?php

namespace App\Http\Controllers;

use App\Models\Slide;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SliderController extends Controller
{
    //
    public function allSlides(){
        $slider = DB::table('slides')->latest()->paginate(5);
        return view('admin.slider.index', compact('slider'));
    }


    public function PostSlide(Request $request){
       $request->validate([
        'title'=>'min:5',
        'description'=>'min:5',
        'image'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
       ]);

       $img = $request->file('image');
       $img_ext = $img->getClientOriginalExtension();
       $name_gen = hexdec(uniqid());

    //    $image->resize(300, 200)->save('brand/' . $name_gen);
       $image_name = $name_gen.'.'.$img_ext;
       $image_url = 'slider/' . $name_gen.'.'.$img_ext;

       $img->move('slider/',$image_name);
       Slide::insert([
        'title'=>$request->title,
        'image'=>$image_url,
        'description'=>$request->description,
       ]);

       return redirect()->route('slides')->with('message', 'Slide inserted successfully');

    }

    public function create(){
        return view('admin.slider.create');
    }

     public function destroy(Request $request, $id){
        $slide = Slide::findOrFail($id);
        unlink($slide->image);
        $slide->delete();
       return redirect()->route('slides')->with('message', 'Slide deleted successfully');

    }
}
