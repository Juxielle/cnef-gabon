<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    public function store(StoreContactMessageRequest $request)
    {
        ContactMessage::create($request->validated());

        $prenom = explode(' ', $request->input('nom'))[0];

        return back()->with('success', app()->isLocale('en')
            ? "Message sent, {$prenom}. CNEF will respond as soon as possible."
            : "Message envoyé, {$prenom}. Le CNEF vous répondra dans les meilleurs délais.");
    }
}
