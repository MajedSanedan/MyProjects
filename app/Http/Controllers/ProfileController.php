<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
class ProfileController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        return view('profile');
    }

    public function update(Request $request)
    {
        $user_id= auth()->user()->id;

        $data = $request->validate([
            'name' => 'required|min:3',
            'email' => ['required', 'email',Rule::unique('users')->ignore($user_id)],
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
                $path = $file->store('/images/users', 'public');
                $data['image'] = '/storage/' . $path;
            }else {
                return back()->withErrors(['image' => 'ملف الصورة غير صالح']);
            }
        }

        User::findOrFail($user_id)->update($data);
        return back();

    }
}
