<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public const SUBJECTS = [
        'Order enquiry',
        'Product enquiry',
        'Delivery',
        'Payment',
        'Complaint or feedback',
        'Other',
    ];

    /** GET /contact */
    public function show(Request $request): View
    {
        return view('pages.contact', [
            'subjects' => self::SUBJECTS,
            'user' => $request->user(),
        ]);
    }

    /** POST /contact : saves the message in MySQL */
    public function store(ContactRequest $request): RedirectResponse
    {
        $thanks = 'Thank you! Your message has been sent. We will get back to you soon.';

        // Bots fill the hidden "website" field, people never see it. Pretend it worked, save nothing.
        if ($request->filled('website')) {
            return redirect()->route('contact')->with('success', $thanks);
        }

        Contact::create($request->safe()->only(['name', 'email', 'phone', 'subject', 'message']) + ['is_read' => false]);

        return redirect()->route('contact')->with('success', $thanks);
    }
}