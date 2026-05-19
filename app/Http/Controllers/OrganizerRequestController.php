<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrganizerRequestMail;

class OrganizerRequestController extends Controller
{
    // SHOW FORM PAGE
    public function create()
    {
        return view('user.become-organizer');
    }

    // STORE FORM DATA
    public function store(Request $request)
{
    $request->validate([
        'full_name' => 'required',
        'phone' => 'required',
        'organization_name' => 'required',
        'event_details' => 'required',
        'id_proof' => 'required|file',
    ]);

    // upload file
    $filePath = $request->file('id_proof')->store('idproofs', 'public');

    // data for email
    $data = [
        'full_name' => $request->full_name,
        'phone' => $request->phone,
        'organization_name' => $request->organization_name,
        'event_details' => $request->event_details,
        'id_proof' => $filePath,
    ];

    // send mail to admin
    Mail::to('varshithanaidu.17@gmail.com')
        ->send(new OrganizerRequestMail($data));

    return redirect('/')
    ->with('success', 'Organizer request submitted successfully!');
}
}
