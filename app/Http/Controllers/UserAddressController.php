<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Models\UserDetails;
use App\Models\UserAddress;
use App\Http\Requests\UpdateUserAddressRequest;

class UserAddressController extends Controller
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
        $user = User::where('email', auth()->user()->email)->first();
        return view('app.address', compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('app.address');
    }


    /**
     * Display the specified resource.
     */
    public function show(UserAddress $userAddress)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UserAddress $userAddress)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserAddressRequest $request, UserAddress $idno)
    {
        UserAddress::create($request->validated());
        return redirect()->route('address.index')->with('success', 'User address saved successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UserAddress $userAddress)
    {
        //
    }
}
