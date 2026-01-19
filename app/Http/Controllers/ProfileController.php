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
        // لتجربة كتابة ملف نصي بسيط
        // \Illuminate\Support\Facades\Storage::disk('public')->put('test.txt', 'This is a test');
        // return 'تم إنشاء الملف';
        $data = $request->validate([
            'name' => 'required|min:3',
            'email' => ['required', 'email'],
            'password' => 'nullable|confirmed|min:8',
            'image' => 'nullable|mimes:jpeg,jpg,png|max:10240'
        ]);

        if ($request->has('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->has('image')) {
            $file = $request->file('image');
            if ($file->isValid()) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                $path = $file->storeAs('images/users', $filename, 'public');
                return dd($path);
            }
        }
    }
}
