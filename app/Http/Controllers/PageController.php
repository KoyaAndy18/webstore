<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $featuredMotorcycles = Motorcycle::where('is_featured', true)
                                         ->where('is_available', true)
                                         ->limit(6)
                                         ->get();
        
        $testimonials = Testimonial::where('is_approved', true)
                                   ->latest()
                                   ->limit(4)
                                   ->get();
        
        return view('home', compact('featuredMotorcycles', 'testimonials'));
    }
    
    public function about()
    {
        return view('about');
    }
    
    public function contact()
    {
        return view('contact');
    }
    
    public function submitContact(Request $request)
    {
        // Validate and store contact message
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);
        
        // Store in database or send email
        // For now, just redirect with success message
        
        return redirect()->route('contact')->with('success', 'Message sent successfully!');
    }
}