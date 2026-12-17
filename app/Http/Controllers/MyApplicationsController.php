<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MyApplicationsController extends Controller
{

    public function index(Request $request)
    {
        return view('my-job-application.index',[
            'applications' => $request->user()->jobApplications()->with([
                        'job' => fn($query) => $query->withCount('jobApplications')
                            ->withAvg('jobApplications', 'expected_salary'),
                        'job.employer'
                    ])->latest()->get()
        ]);
    }




    public function destroy(string $id)
    {
        //
    }
}
