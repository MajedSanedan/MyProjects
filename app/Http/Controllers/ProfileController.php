<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    //
    public function index()
    {
        return view('profile');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|min:3',
            'email' => ['required', 'email'],
            'password' => 'nullable|confirmed|min:8',
            'image' => 'nullable|mimes:jpeg,jpg,png'
        ]);

        if ($request->has('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            if ($file->isValid()) {
                //هنا
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                $path = $file->storeAs('images/users', $filename, 'public');

                dd($path); // للاختبار

                $data['image'] = $path;
            }
        }
    }
}
