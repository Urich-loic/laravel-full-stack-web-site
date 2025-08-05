<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;
use Intervention\Image\ImageManager;

class ServiceController extends Controller
{
    //

    public function index()
    {
        $services = Service::latest()->paginate(5);
        return view('admin.services.index', compact('services'));
    }

    public function createService()
    {
        return view('admin.services.create');
    }


    public function storeService(Request $request)
    {
        $request->validate(
            [
                'title' => 'required|min:5',
                'description' => 'required|min:10',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ],
            [
                'title' => 'title required and must be at least 5 characters',
                'description' => 'description required and must be at least 10 characters',
                'image' => 'image|mimes:jpeg,png,jpg,gif,svg',
            ]
        );

        $service_img = $request->file('image');
        // dd($service_img);

        $img_ext = $service_img->getClientOriginalExtension();
        $img_gen = hexdec(uniqid());
        $image_name = $img_gen . '.' . $img_ext;
        $img_path = 'services/';
        $finale_img = $img_path . $image_name;

        $service_img->move('services/', $image_name);

        // $image = Image::read($request->file('image'))->resize(100, 100,)->save('services/', $image_name);
        Service::insert([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $finale_img,
        ]);



        return redirect()->route('serviceIndex')->with('message', 'Service created successfully');
    }

    public function deleteService($id)
    {
        $image = Service::findOrFail($id);
        unlink($image->image);
        $image->delete();
        return redirect()->route('serviceIndex')->with('message', 'Service deleted successfully');
    }
}
