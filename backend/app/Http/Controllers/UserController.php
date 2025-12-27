<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function setGender(Request $request)
    {
        $request->validate([
            'gender' => 'required|in:male,female',
        ]);

        $request->user()->update([
            'gender' => $request->gender,
        ]);

        return response()->json(['message' => 'Gender updated successfully']);
    }

    public function setMode(Request $request)
    {
        $request->validate([
            'mode' => 'required|in:text,video',
        ]);

        $request->user()->update([
            'mode_preference' => $request->mode,
        ]);

        return response()->json(['message' => 'Mode preference updated successfully']);
    }

    public function setCountry(Request $request)
    {
        $request->validate([
            'country' => 'required|string|max:255',
        ]);

        $request->user()->update([
            'country' => $request->country,
        ]);

        return response()->json(['message' => 'Country updated successfully']);
    }

    public function setInterests(Request $request)
    {
        $request->validate([
            'interests' => 'required|array',
        ]);

        $request->user()->update([
            'interests' => $request->interests,
        ]);

        return response()->json(['message' => 'Interests updated successfully']);
    }

    public function getProfile(Request $request)
    {
        return response()->json($request->user());
    }
}

