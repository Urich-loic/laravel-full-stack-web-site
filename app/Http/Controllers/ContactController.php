<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ContactForm;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    //


    public function index()
    {
        $contacts = DB::table('contacts')->latest()->paginate(8);
        return view('admin.contact.index', compact('contacts'));
    }

    public function create()
    {

        return view('admin.contact.create');
    }

    public function store(Request $request)
    {
        // dd($request);
        $request->validate(
            [
                'address' => 'required',
                'email' => 'required|email',
                'phone' => 'required|min:7'
            ],
            [
                'address' => 'The address is required and must bea string',
                'email' => 'The email is required',
                'phone' => 'The phone is required and must be aleast 7 charaters'
            ]
        );

        Contact::insert([
            'address' => $request->address,
            'email' => $request->email,
            'phone' => $request->phone,
            'created_at' => Carbon::now(),
        ]);


        return redirect()->route('index')->with('message', 'Contact created successfully');
    }


    public function edit($id)
    {
        $contact = Contact::findOrFail($id);
        return view('admin.contact.edit', compact('contact'));
    }


    public function update(Request $request, $id)
    {

        $request->validate([
            [
                'address' => 'required',
                'email' => 'required|email',
                'phone' => 'required|min:7'
            ],
            [
                'address' => 'The address is required and must bea string',
                'email' => 'The email is required',
                'phone' => 'The phone is required and must be aleast 7 charaters'
            ]
        ]);



        // Contact::findOrFail($id)->update([
        //     'address' => $request->address,
        //     'email' => $request->email,
        //     'phone' => $request->phone,
        //     'created_at' => Carbon::now(),
        // ]);


        return redirect()->route('index')->with('message', 'Contact updated successfully');
    }

    public function delete() {}




    // front contact controller

    public function contact()
    {
        $contact = Contact::all()->first();
        return view('front.contact.index', compact('contact'));
    }


    public function storeSubmittedForm(Request $request)
    {
        $request->validate(
            [
                'name' => 'required',
                'email' => 'required',
                'subject' => 'required',
                'message' => 'required'
            ],
            [
                'name' => 'The Name is required !',
                'email' => 'The email is required !',
                'subject' => 'The phone is required !',
                'message' => 'The phone is required !',
            ]
        );

        ContactForm::insert([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'created_at' => Carbon::now(),
        ]);


        return redirect()->route('contact')->with('message', 'Contact created successfully');
    }

    public function messages()
    {
        $messages = DB::table('contact_forms')->latest()->paginate(8);
        return view('admin.contact.messages', compact('messages'));
    }

    public function deleteMessage($id){
        $message = ContactForm::findOrFail($id);
        $message->delete();
        return redirect()->route('messages')->with('message','Message deleted successfully');
        }
}
