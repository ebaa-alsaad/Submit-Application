<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Helpers\FileHelper;
use App\Models\Application;
use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;
use App\Mail\ApplicationSubmitted;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ApplicationRequest;

class ApplicationController extends Controller
{
    public function __construct() {
        $this->middleware('auth');
     }

    public function create() {
        return view('applications.create');
    }

    public function store(ApplicationRequest $request)
    {
        $user = $request->user();

        $files = FileHelper::uploadMultiple($request->file('files', []), 'applications/' . $user->id);

         $application = Application::create(array_merge(
            $request->validated(),
            [
                'user_id' => $user->id,
                'files' => $files,
            ]
        ));

        $pdf = PDF::loadView('emails.application_pdf', ['application' => $application]);
        // $pdfPath = 'temp/application_' . $application->id . '_' . time() . '.pdf';
        // Storage::put($pdfPath, $pdf->output());

        $adminEmail = config('mail.admin_address', env('ADMIN_EMAIL'));
        Mail::to($adminEmail)->send(new ApplicationSubmitted($application,  $pdf->output()));

        return ResponseHelper::create($application, "Application submitted successfully");

    }

}
