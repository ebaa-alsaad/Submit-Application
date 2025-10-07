<?php

namespace App\Mail;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Queue\ShouldQueue;

class ApplicationSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $application;
    public $pdfOutput;

    public function __construct(Application $application, $pdfOutput)
    {
        $this->application = $application;
        $this->pdfOutput = $pdfOutput;
    }


    public function build()
    {
        $mail = $this->subject('New Application Submitted: #' . $this->application->id)
                     ->markdown('emails.application_submitted')
                     ->with(['application' => $this->application]);

        // attach uploaded files
        if (!empty($this->application->files)) {
            foreach ($this->application->files as $file) {
                if (Storage::disk('public')->exists($file)) {
                    $mail->attach(Storage::disk('public')->path($file));
                }
            }
        }

        // attach PDF
        $mail->attachData($this->pdfOutput, 'Application_Summary.pdf', [
            'mime' => 'application/pdf',
        ]);

        return $mail;
    }
}
