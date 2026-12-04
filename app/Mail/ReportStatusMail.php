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
        $subject = $this->status === 'pending' && $this->audience === 'student'
            ? 'UniKL MIIT BookHub - We received your report'
            : ($this->status === 'pending'
                ? 'UniKL MIIT BookHub - New Report Submitted'
                : 'UniKL MIIT BookHub - Report ' . ucfirst($this->status));

        return $this->subject($subject)
                    ->view('emails.report_status');
    }
}
