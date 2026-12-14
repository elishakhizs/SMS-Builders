<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Appointment;

class PageController extends Controller
{
    public function home()
    {
        $services = Service::where('is_active', true)
        ->orderBy('id')
        ->take(3)
        ->get();

        return view('pages.home', compact('services'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        $services = Service::where('is_active', true)
        ->orderBy('id')
        ->get();

        return view('pages.services', compact('services'));
    }

    public function portfolio()
    {
        return view('pages.portfolio');
    }

    public function appointments()
    {
        return view('pages.appointments');
    }

    public function contact()
    {
        return view('pages.contact');
    }


    public function storeAppointment(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'appointment_type' => 'required|in:Office Consultation,On-site Property Inspection',
            'preferred_date' => 'nullable|date|after_or_equal:today',
            'message' => 'nullable|string|max:3000',
        ]);

        Appointment::create($validated);

        return redirect()
            ->route('contact')
            ->with('success', 'Your consultation request has been submitted successfully.');
    }

}