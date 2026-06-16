<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMailRequest;
use App\Models\Mails;
use App\Models\User;
use App\Models\Attachments;

class MailController extends Controller
{
    public function compose()
    {
        $users = User::where('id', '!=', auth()->id())
                    ->orderBy('name')
                    ->get();

        return view('mail.compose', compact('users'));
    }

   

     public function inbox()
    {
        $mails = Mails::where('receiver_id', auth()->id())
            ->latest()
            ->get();

        return view('mail.inbox', compact('mails'));
    }

    public function sent()
    {
        $mails = Mails::where('sender_id', auth()->id())
            ->latest()
            ->get();

        return view('mail.sent', compact('mails'));
    }

    public function show($id)
    {
        $mail = Mails::where(function ($query) {
                $query->where('receiver_id', auth()->id())
                      ->orWhere('sender_id', auth()->id());
            })
            ->with(['sender', 'receiver'])
            ->findOrFail($id);

       
        if ($mail->receiver_id === auth()->id()) {
            $mail->update(['status' => 'read']);
        }

        return view('mail.show', compact('mail'));
    }

    public function store(StoreMailRequest $request)
{
    // dd($request->all());
    $mail = Mails::create([
        'sender_id'   => auth()->id(),
        'receiver_id' => $request->receiver_id,
        'subject'     => $request->subject,
        'body'        => $request->body,
        'status'      => 'unread',
    ]);

  
    // dd($request->file('attachments'));
    if ($request->hasFile('attachments')) {

        foreach ($request->file('attachments') as $file) {

            $path = $file->store('mails', 'public');

            Attachments::create([
                'mail_id'   => $mail->id,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }
    }

    return redirect()
        ->route('mail.inbox')
        ->with('success', 'Mail sent successfully with attachments.');
}

public function download($id)
{
    $attachment = Attachments::with('mail')->findOrFail($id);

    // Security check
    $userId = auth()->id();

    if (
        $attachment->mail->sender_id !== $userId &&
        $attachment->mail->receiver_id !== $userId
    ) {
        abort(403);
    }

    return Storage::disk('public')->download(
        $attachment->file_path,
        $attachment->file_name
    );
}
}