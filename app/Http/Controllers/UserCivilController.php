<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Models\UserDetails;
use App\Models\UserSex;
use App\Http\Requests\UpdateUserSexRequest;
class UserCivilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $applicant = UserDetails::where('idno', Auth::user()->idno)->first();
        if (!$applicant) {
            return redirect()->route('details.index')->with('error', 'Please complete your profile first.');
        }
        $user = User::where('idno', auth()->user()->idno)->first();
        return view('app.civil', compact('user'));
    }




    /**
     * Display the specified resource.
     */
    public function show(UserDetails $userDetails)
    {
        //
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserSexRequest $request, UserSex $idno)
    {
        UserSex::create($request->validated());
        return redirect()->route('sex.index')->with('success', 'User sex and gender saved successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UserDetails $userDetails)
    {
        //
    }
}
