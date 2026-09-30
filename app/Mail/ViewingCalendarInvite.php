<?php

namespace App\Mail;

use App\Models\Listings;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ViewingCalendarInvite extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Listings $listing,
        public string $viewingDate,
        public string $attendeeEmail,
    ) {}

    public function build()
    {
        return $this->subject('Property viewing: '.($this->listing->name ?: 'BidHub listing'))
            ->view('emails.viewing-calendar-invite')
            ->with([
                'listing' => $this->listing,
                'parsedViewingDate' => Carbon::parse($this->viewingDate),
            ])
            ->attachData(
                $this->calendarInvite(),
                'bidhub-viewing-'.$this->listing->id.'-'.$this->viewingDate.'.ics',
                ['mime' => 'text/calendar; method=REQUEST; charset=UTF-8'],
            );
    }

    private function calendarInvite(): string
    {
        $start = Carbon::parse($this->viewingDate)->startOfDay();
        $end = $start->copy()->addDay();
        $listingName = $this->escapeCalendarText($this->listing->name ?: 'BidHub listing');
        $location = $this->escapeCalendarText($this->listing->location ?: 'Nairobi, Kenya');
        $description = $this->escapeCalendarText($this->listing->description ?: 'Property viewing arranged through BidHub.');
        $organizerEmail = config('mail.from.address');

        return implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//BidHub//Property Viewing//EN',
            'CALSCALE:GREGORIAN',
            'METHOD:REQUEST',
            'BEGIN:VEVENT',
            'UID:viewing-'.$this->listing->id.'-'.$start->format('Ymd').'@bidhub',
            'DTSTAMP:'.now()->utc()->format('Ymd\\THis\\Z'),
            'DTSTART;VALUE=DATE:'.$start->format('Ymd'),
            'DTEND;VALUE=DATE:'.$end->format('Ymd'),
            'SUMMARY:Property viewing: '.$listingName,
            'DESCRIPTION:'.$description,
            'LOCATION:'.$location,
            'ORGANIZER;CN=BidHub:mailto:'.$organizerEmail,
            'ATTENDEE;RSVP=TRUE:mailto:'.$this->attendeeEmail,
            'END:VEVENT',
            'END:VCALENDAR',
            '',
        ]);
    }

    private function escapeCalendarText(string $value): string
    {
        return str_replace(
            ["\\", ";", ",", "\r\n", "\n", "\r"],
            ["\\\\", "\\;", "\\,", "\\n", "\\n", "\\n"],
            $value,
        );
    }
}
