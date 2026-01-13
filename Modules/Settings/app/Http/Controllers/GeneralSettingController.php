<?php

namespace Modules\Settings\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Settings\Models\GeneralSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Modules\Users\Models\User as ModelsUser;

class GeneralSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function GeneralSetting(Request $request)
    {
        $updatedata = $request->except(['_token']);
        foreach ($updatedata as $key => $data) {
            GeneralSetting::updateOrCreate(
                ['name' => $key],
                ['value' => $data],
            );
        }
        return redirect()->back()->with('success', 'GeneralSetting Updated Successfully.');
    }


    public function indexList()
    {
        $alldata = GeneralSetting::get()->toArray();
        $arrangedData = array_column($alldata, 'value', 'name');

        return response()->json([
            'success' => true,
            'data' => $arrangedData
        ]);
    }

    public function getUserData($id)
    {
        $alldata = ModelsUser::find($id); // Retrieve the user data

        if ($alldata) {
            return response()->json([
                'success' => true,
                'data' => $alldata
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'User not found.'
            ]);
        }
    }




    public function update(Request $request)
    {
        // Get the user by ID from the request (assuming u_id is passed)
        $user = User::findOrFail($request->u_id); // Retrieve the user by ID

        // Validate the incoming data
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id], // Unique check, excluding current user
            'password' => ['nullable', 'confirmed', 'string'], // 'confirmed' ensures password_confirmation matches password
            'o_password' => ['nullable', 'string', function ($attribute, $value, $fail) use ($user) {
                if ($value && !Hash::check($value, $user->password)) {
                    $fail('The provided old password is incorrect.');
                }
            }],
        ]);

        // Update the user's information
        $user->name = $request->name;
        $user->email = $request->email;

        // If password is provided and validated, update it
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password); // Hash the new password
        }

        // Save the updated user data
        $user->save();

        // Return a JSON response
        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GeneralSetting $generalSetting)
    {
        //
    }


}
