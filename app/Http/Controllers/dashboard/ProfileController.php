<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;


class ProfileController extends Controller
{
  public function profile_view()
  {
    $user = Auth::user();
    $updatedUser = User::find($user->id);
    return view('content.dashboard.profile', ['user' => $updatedUser]);
  }

  public function profile_update(Request $request)
  {
    $user = Auth::user();

    $validator = Validator::make(
        $request->all(),
        [
            'email' => [
                'required', 
                'email',
                Rule::unique('users')->ignore($user->id), 
            ],
            'name' => ['required',],
        ],
        [
            'email.required' => 'メールフィールドは必須です。',
            'email.email' => 'メールは有効なメールアドレスである必要があります。',
            'email.unique' => 'メールアドレスがすでに登録されています。',
            'name.required' => '氏名フィールドは必須です。',
        ]
    );

    if($validator->fails()){
        $notification = array(
            'message' => implode(' ', $validator->errors()->all()),
            'alert-type' => 'error'
        );
        return redirect()->route('profile')->withInput()->with($notification);
    }
    
    $updatedUser = User::find($user->id);
    $updatedUser->name = $request['name'];
    $updatedUser->email = $request['email'];
    $updatedUser->save();
    
    return view('content.dashboard.profile', ['user' => $updatedUser]);
  }

  public function password_update(Request $request)
  {
    $user = Auth::user();
    $updatedUser = User::find($user->id);
    $updatedUser->password = Hash::make($request['password']);
    $updatedUser->save();

    return view('content.dashboard.profile', compact('user'));
  }

  public function setting_view()
  {
    return view('content.dashboard.setting');
  }
}
