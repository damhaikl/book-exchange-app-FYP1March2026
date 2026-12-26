<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReportStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $report;
    public $status;
    public $audience;
    public $reviewerName;

    public function __construct($report, $status, $audience = 'admin', $reviewerName = null)
    {
        $this->report = $report;
        $this->status = $status;
        $this->audience = $audience;
        $this->reviewerName = $reviewerName;
    }

        
    public function build()
    {
        if ($this->report->type === 'review') {

            if ($this->status === 'pending' && $this->audience === 'student') {
                $subject = 'UniKL MIIT BookHub - Rating & Review Report Submitted';

            } elseif ($this->status === 'pending') {
                $subject = 'UniKL MIIT BookHub - New Rating & Review Report';

            } elseif ($this->audience === 'student') {
                $subject = 'UniKL MIIT BookHub - Your Rating & Review Report Has Been ' . ucfirst($this->status);

            } else {
                $subject = 'UniKL MIIT BookHub - Rating & Review Report ' . ucfirst($this->status);
            }

        } else {

            // Keep existing Book Listing Report email subjects unchanged.
            $subject = $this->status === 'pending' && $this->audience === 'student'
                ? 'UniKL MIIT BookHub - We received your report'
                : ($this->status === 'pending'
                    ? 'UniKL MIIT BookHub - New Report Submitted'
                    : 'UniKL MIIT BookHub - Report ' . ucfirst($this->status));
        }

        return $this->subject($subject)
                    ->view('emails.report_status');
    }

}
