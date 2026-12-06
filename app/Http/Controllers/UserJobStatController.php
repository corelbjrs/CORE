<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\JobStat;
use App\Models\UserDetails;
use App\Http\Requests\StoreUserJobStatRequest;

class UserJobStatController extends Controller
{
    public function index()
    {
        $applicant = UserDetails::where('idno', Auth::user()->idno)->first();
        if (!$applicant) {
            return redirect()->route('details.index')->with('error', 'Please complete your profile first.');
        }

        $jobstat = JobStat::where('idno', auth()->user()->idno)->first();
        return view('app.jobstat', compact('jobstat'));
    }
    // public function updateContact(UpdateUserContactDetailsRequest $request, $idno)
    // {
    //     $validatedData = $request->validated();
    //     $userContact = UserDetails::where('idno', $idno)->firstOrFail();
    //     $userContact->update($validatedData);
    //     return redirect()->route('civil.index')->with('success', 'User contact information saved successfully.');

    // }
}
