<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\Request;

class MyApplicationsController extends Controller
{

    public function index(Request $request)
    {
        return view('my-job-application.index',[
            'applications' => $request->user()->jobApplications()->with([
                        'job' => fn($query) => $query->withCount('jobApplications')
                            ->withAvg('jobApplications', 'expected_salary')
                            ->withTrashed(),
                        'job.employer'
                    ])->latest()->get()
        ]);
    }




    public function destroy(JobApplication $myJobApplication)
    {
        $myJobApplication->delete();
        return redirect()->back()->with(
            'success','Job Application removed.'
        );
    }
}
