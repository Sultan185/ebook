<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\User;

class ContactsController extends Controller
{
    public function about()
    {
        return view('about us.about_us');
    }
    public function contact()
    {
        return view('about us.contact_us');
    }
    public function ShowContact()
    {
        $contacts = Contact::get()->all();


        return view('admin.contact.show_contact', compact('contacts'));
    }

    public function storeContact(Request $request)
    {
        // Validate the input data
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        $contact = new Contact();
        $contact->name = $request->input('name');
        $contact->email = $request->input('email');
        $contact->message = $request->input('message');
        if (Auth::check()) {
            $user = Auth::user();
            $contact->user_id = $user->id;
        }

        // Save the contact to the database
        $contact->save();

        return redirect()->back()->with('success', 'Contact created successfully');
    }
}
