<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactMessage;

class PagesController extends Controller
{
    public function home()
    {
        return view('home');
    }
    public function about()
    {
        return view('front.pages.about-us');
    }
    public function contact()
    {
        return view('front.pages.contact-us');
    }
    public function faq()
    {
        return view('front.pages.faq');
    }
    public function terms()
    {
        return view('front.pages.terms-and-conditions');
    }
    public function privacy()
    {
        return view('front.pages.privacy-policy');
    }
    public function storeContactMessage(Request $request)
    {
        // Validate the request data
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // Here you would typically save the contact message to the database or send an email
        // For example:
        ContactMessage::create($request->all());

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }
}
