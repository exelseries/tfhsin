<?php

namespace App\Mail;

use App\Models\EmailCampaign;
use App\Models\EmailCampaignRecipient;
use Illuminate\Mail\Mailable;

class CampaignMessage extends Mailable
{
    public function __construct(
        public EmailCampaign $campaign,
        public EmailCampaignRecipient $recipient
    ) {
        //
    }

    public function build(): self
    {
        $mail = $this
            ->from($this->campaign->from_email, $this->campaign->from_name)
            ->subject($this->campaign->subject)
            ->view('emails.campaign')
            ->with([
                'campaign' => $this->campaign,
                'recipient' => $this->recipient,
            ]);

        if (filled($this->campaign->reply_to)) {
            $mail->replyTo($this->campaign->reply_to);
        }

        return $mail;
    }
}
