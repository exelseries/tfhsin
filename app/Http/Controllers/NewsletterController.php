<?php

namespace App\Http\Controllers;

use App\Models\EmailCampaignRecipient;
use App\Models\EmailList;
use App\Models\EmailSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsletterController extends Controller
{
    public function show(): View
    {
        return view('site.newsletter', [
            'lists' => EmailList::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'state' => ['nullable', 'string', 'max:100'],
            'email_list_id' => ['nullable', 'exists:email_lists,id'],
        ]);

        $subscriber = EmailSubscriber::query()->updateOrCreate(
            ['email' => Str::lower($data['email'])],
            [
                'name' => $data['name'] ?? null,
                'phone' => $data['phone'] ?? null,
                'state' => $data['state'] ?? null,
                'source' => 'public_newsletter_form',
                'status' => 'subscribed',
                'unsubscribe_token' => (string) Str::uuid(),
                'unsubscribed_at' => null,
                'subscribed_at' => now(),
            ]
        );

        $list = filled($data['email_list_id'] ?? null)
            ? EmailList::query()->find($data['email_list_id'])
            : EmailList::query()->firstOrCreate(
                ['slug' => 'newsletter'],
                ['name' => 'Newsletter', 'description' => 'Public website newsletter signups.', 'is_active' => true]
            );

        $subscriber->lists()->syncWithoutDetaching([$list->id]);

        return back()->with('newsletter_status', 'Thank you. You are subscribed to X-NGO updates.');
    }

    public function unsubscribe(string $token): View
    {
        $subscriber = EmailSubscriber::query()
            ->where('unsubscribe_token', $token)
            ->first();

        $recipient = null;

        if (! $subscriber) {
            $recipient = EmailCampaignRecipient::query()
                ->with('subscriber')
                ->where('tracking_token', $token)
                ->first();
            $subscriber = $recipient?->subscriber;
        }

        if ($subscriber) {
            $subscriber->unsubscribe();
            $recipient?->forceFill(['status' => 'unsubscribed'])->save();
        }

        return view('site.newsletter-status', [
            'title' => $subscriber ? 'You have been unsubscribed' : 'Subscriber not found',
            'message' => $subscriber
                ? 'You will no longer receive X-NGO campaign emails. You can subscribe again from the website at any time.'
                : 'The unsubscribe link is invalid or has expired.',
        ]);
    }

    public function open(string $token)
    {
        $recipient = EmailCampaignRecipient::query()
            ->with('campaign')
            ->where('tracking_token', $token)
            ->first();

        if ($recipient && ! $recipient->opened_at) {
            $recipient->forceFill([
                'status' => $recipient->status === 'sent' ? 'opened' : $recipient->status,
                'opened_at' => now(),
            ])->save();
            $recipient->campaign->increment('total_opened');
        }

        $pixel = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII=');

        return response($pixel, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }

    public function click(Request $request, string $token): RedirectResponse
    {
        $recipient = EmailCampaignRecipient::query()
            ->with('campaign')
            ->where('tracking_token', $token)
            ->first();

        if ($recipient && ! $recipient->clicked_at) {
            $recipient->forceFill([
                'status' => 'clicked',
                'clicked_at' => now(),
            ])->save();
            $recipient->campaign->increment('total_clicked');
        }

        $target = base64_decode((string) $request->query('url'), true) ?: url('/');

        if (! str_starts_with($target, 'http://') && ! str_starts_with($target, 'https://')) {
            $target = url(str_starts_with($target, '/') ? $target : '/'.$target);
        }

        return redirect()->away($target);
    }
}
