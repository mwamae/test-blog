<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function subscribe(Request $request) {
        $validated = $request->validateWithBag('SubscribeRequest', [
            'email'=>['required','email'],
        ]);

        Contact::create(['email' => $request->email]);


       return response(['success'=> true]);
    }
}
