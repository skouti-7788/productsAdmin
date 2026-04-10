<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inscriptions;
class UsersController extends Controller
{
    public function index()
    {
        return view('users.users');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required|min:6',
        ], ['message'=>'Please fill in all the fields correctly. The message must be at least 6 characters long.']);

        return redirect()->back()->with('success', 'User created successfully!');
    }
    public function showInscription()
    {
        return view('users.inscription');
    }
    public function storeInscription(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'age' => 'required|integer|min:18',
            'telehpone' => 'required|numeric',
            'password' => [ 'required', 'min:8', 'regex:/[A-Za-z]/', 'regex:/[0-9]/' ],
            'password_confirmation' => 'required|same:password',
        ],
        [
            // 'name.required' => 'Please enter your name.',
            // 'email.required' => 'Please enter your email address.',
            // 'email.email' => 'Please enter a valid email address.',
            // 'age.required' => 'Please enter your age.',
            // 'age.integer' => 'Age must be a number.',
            // 'age.min' => 'You must be at least 18 years old to register.',
            // 'telehpone.required' => 'Please enter your telephone number.',
            // 'telehpone.numeric' => 'Telephone number must be numeric.',
            // 'password.required' => 'Please enter a password.',
            // 'password.min' => 'Password must be at least 8 characters long.',
            // 'password.regex' => 'Password must contain letters, numbers, and special characters.',
            // 'password_confirmation.required' => 'Please confirm your password.',
            // 'password_confirmation.same' => 'Password confirmation does not match the password.',
        ]);
        Inscriptions::create($validated);
        return redirect()->back()->with('success', 'User created successfully!');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
