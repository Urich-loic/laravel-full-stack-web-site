<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\MultiPics;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
use PhpParser\Node\Expr\AssignOp\Mul;

class BrandController extends Controller
{
    //
    public function index()
    {
        $brand = Brand::latest()->paginate(10); // Assuming you want to paginate the results
        return view('admin/brand/index', compact('brand')); // Assuming you have a view for brand listing
    }

    public function Store(Request $request)
    {

        // Validate and store the brand data
        $request->validate(
            [
                'brand_name' => 'required|string|max:255',
                'brand_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ],
            [
                'brand_name.required' => 'Brand name is required.',
                'brand_image.required' => 'Brand image is required.',
            ]
        );

        $brand_image = $request->file('brand_image');

        // $name_gen = hexdec(uniqid());
        // $img_ext = strtolower($brand_image->getClientOriginalExtension());
        // $img_name = $name_gen . '.' . $img_ext;
        // $upload_path = 'brand/';
        // $image_url = $upload_path . $img_name;
        // $brand_image->move($upload_path, $img_name);


        $name_gen = hexdec(uniqid()) . '.' . $brand_image->getClientOriginalExtension();
        $image = Image::read($brand_image);
        $image->resize(300, 200)->save('brand/' . $name_gen);
        $image_url = 'brand/' . $name_gen;

        Brand::insert([
            'brand_name' => $request->brand_name,
            'brand_image' => $image_url,
            'user_id' => Auth::user()->id,
            'created_at' => Carbon::now(),
        ]);

        $notification = array(
            'message'=>'Brand inserted successfully',
            'alert-type'=>'success'
        );


        return redirect()->route('brand')->with($notification);
    }

    public function Edit($id)
    {
        $brand = Brand::findOrFail($id);
        return view('admin.brand.edit', compact('brand')); // Assuming you have a view for editing brand
    }

    public function Update(Request $request, $id)
    {
        // Validate and store the brand data
        $request->validate(
            [
                'brand_name' => 'required|string|min:4',
            ],
            [
                'brand_name.required' => 'Brand name is required.',
            ]
        );


        $old_img = $request->old_brand_image;

        $brand_image = $request->file('brand_image');

        if ($brand_image) {
            // $name_gen = hexdec(uniqid());
            // $img_ext = strtolower($brand_image->getClientOriginalExtension());
            // $img_name = $name_gen . '.' . $img_ext;
            // $upload_path = 'brand/';
            // $image_url = $upload_path . $img_name;
            // $brand_image->move($upload_path, $img_name);

            // dd($brand_image);
            $name_gen = hexdec(uniqid()) . '.' . $brand_image->getClientOriginalExtension();
            $image = Image::read($brand_image);

            $image->resize(300, 200)->save('brand/' . $name_gen);

            $image_url = 'brand/' . $name_gen;
            unlink($old_img); // Delete the old image file from the server
            Brand::findOrFail($id)->update([
                'brand_name' => $request->brand_name,
                'brand_image' => $image_url,
                'user_id' => Auth::user()->id,
                'created_at' => Carbon::now(),
            ]);

            $notification = array(
            'message'=>'Brand updated successfully',
            'alert-type'=>'success'
        );


            return redirect()->route('brand')->with($notification);
        } else {
            Brand::findOrFail($id)->update([
                'brand_name' => $request->brand_name,
                'user_id' => Auth::user()->id,
                'created_at' => Carbon::now(),
            ]);

            return redirect()->route('brand')->with('name_success', 'Brand name updated successfully without changing the image.');
        }
    }

    function Destroy($id)
    {
        $image = Brand::findOrFail($id);
        $img_path = $image->brand_image;
        unlink($img_path); // Delete the image file from the server

        Brand::findOrFail($id)->delete();
        // Delete the brand record from the database

        $notification = array(
            'message'=>'Image deleted',
            'alert-type'=> 'warning'
        );

        return redirect()->route('brand')->with($notification);
    }




    // Multi Images

    public function MultiImages()
    {
        $images = MultiPics::latest()->paginate(5); // Assuming you have a MultiImage model for handling multiple images
        return view('admin/multipics/index', compact('images')); // Assuming you have a view for displaying multiple images
    }

    public function storeImg(Request $request)
    {

        $images = $request->file('pic_name');

        foreach ($images as $image) {


            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $image = Image::read($image);
            $image->resize(300, 200)->save('images/' . $name_gen);
            $image_url = 'images/' . $name_gen;

            MultiPics::insert([
                'pic_name' => $image_url,
                'created_at' => Carbon::now(),
            ]);
        }
        return redirect()->route('images')->with('success', 'images created successfully.');
    }




    // Master admin conroller settings


    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}
