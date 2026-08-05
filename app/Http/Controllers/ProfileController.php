<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\UserName;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Show the page (form + table)
    public function create()
    {
        return view('User.userpage');
    }

      private function validateUser(Request $request, $id = null)
    {
        return Validator::make($request->all(), [
            'first_name' => 'required|string|max:50',
            'last_name'  => 'required|string|max:50',
            'email'=>'required|email|unique:user_names,email'. ($id ? ",$id" : ''),
         //   'email'      => 'required|email|unique:user_names,email,' . $id,
            'phone'      => 'required|numeric|digits:11',

            // password is required on create, optional on update
            // (leave blank in the form to keep the current password)
            'password'   => $id ? 'nullable|min:8' : 'required|min:8',

            'hobbies'    => 'required|array|min:1',
         
        ], [
            'first_name.required' => 'First name is required',
            'last_name.required'  => 'Last name is required',
            'email.required' => 'Email is required',
            'email.email'    => 'Enter a valid email',
            'email.unique'   => 'Email already exists',
            'phone.required' => 'Phone number is required',
            'phone.digits'   => 'Phone number must be 11 digits',
            'password.required' => 'Password is required',
            'password.min'      => 'Password must be at least 8 characters',
            'hobbies.required' => 'Select at least one hobby',
        ]);
    }

    public function index() {
    $users = UserName::latest()->get();
    return response()->json([
        'status' => true,
        'data' => $users
    ]);
}

public function show($id) {
    $user = UserName::find($id);
    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'User not found'
        ], 404);
    }
    return response()->json([
        'status' => true,
        'data' => $user
    ]);
}
public function store(Request $request) {
    Log::info("START");
    Log::info('', $request->all());
    
    $validator = $this->validateUser($request);
    if ($validator->fails()) {
        Log::error('fail', $validator->errors()->toArray());
        return response()->json([
            'status' => false, 
            'errors' => $validator->errors()
        ], 422);
    }
    
    Log::info('Valid Pass');
    try {
        $hobbies = implode(',', $request->hobbies ?? []);
        Log::info('Hobbies', ['hobbies' => $hobbies]);
        
        $user = UserName::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
    'email'      => $request->email,
    'phone'      => $request->phone,
            'image' => $request->image,
            'hobbies' => $hobbies,
            'password' => Hash::make($request->password),
        ]);
        
        Log::info('User', ['user-id' => $user->id]);
        return response()->json([
            'status' => true,
            'message' => 'User saved',
            'data' => $user
        ]);
    } catch (\Exception $e) {
       Log::error('STORE', [
            'message' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile()
        ]);
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}


public function uploadImage(Request $request) {
    if (!$request->hasFile('image')) {
        return response()->json([
            'message' => 'No image'
        ], 400);
    }
    
    $image = $request->file('image');
    
    if ($request->id) {
        $imageName = $request->first_name . '_' . $request->last_name . '_' . $request->email . '.' . $image->getClientOriginalExtension();
    } else {
        $imageName = $request->first_name . '_' . $request->last_name . '_' . $request->email . '.' . $image->getClientOriginalExtension();
    }
    
    $path = $image->storeAs('images', $imageName,'public');
    return response()->json([
   'message'=>'Upload successfully',
   'path'=>$path
    ]);
}


public function update(Request $request, $id) {
    $user = UserName::find($id);
    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'User not found'
        ], 404);
    }
    
    $validator = $this->validateUser($request, $id);
    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }
    
    $imagePath = $user->image;
    if ($request->filled('image')) {
        $imagePath = $request->image;
    }

    $data = [
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'email' => $request->email,
        'phone' => $request->phone,
        'hobbies' => implode(',', $request->hobbies ?? []),
        'image' => $imagePath,
    ];

if ($request->filled('password')) {
        $data['password'] = Hash::make($request->password);
    }
    
    $user->update($data);
    return response()->json([
        'status' => true,
        'message' => 'User updated',
        'data' => $user
    ]);
}


   // DELETE /users/{id} - delete
    public function destroy($id)
    {
        $user = UserName::find($id);

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User not found',
            ], 404);
        }

        if ($user->image) {
        if (Storage::disk('public')->exists($user->image)) {
            Storage::disk('public')->delete($user->image);
        }
    }
        $user->delete();

        return response()->json([
            'status'  => true,
            'message' => 'User deleted successfully',
        ]);
    }
}









































