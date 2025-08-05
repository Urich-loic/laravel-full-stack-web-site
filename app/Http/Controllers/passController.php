<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Hash;

class passController extends Controller
{
    //
    public function userProfile(){
        return view('admin.user.index');
    }

    public function cPass(){
        return view('admin.user.cpass');
    }

    public function updatePass(Request $request){
            $request->validate([
                'old_password'=>'required',
                'password'=>'required|confirmed'
            ]);

            $hashed_password = FacadesAuth::user()->password;
            // dd($hashed_password);

            if(Hash::check($request->old_password, $hashed_password)){
                $user = User::find(FacadesAuth::id());
                // dd($user);
                $user->password = Hash::make($request->password);
                $user->save();

                FacadesAuth::logout();
                return redirect()->route('login')->with('message','passoword reset successfully');
            }else{
                return redirect()->back()->with('message','passoword reset failed');
            }

    }


    public function userProfileUpdate(Request $request){
        if(FacadesAuth::user()){

            $user = User::find(FacadesAuth::user()->id);

            return view('admin.user.updateprofile', compact('user'));

        }


    }

     public function updateProfileInformation(Request $request)
    {
        $user = User::find(FacadesAuth::user()->id);

        $user->update([
            'email'=>$request->email,
            'name'=>$request->name
        ]);


        return redirect()->back()->with('message', 'profile info updated');
    }
}
