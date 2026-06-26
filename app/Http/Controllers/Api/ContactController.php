<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|email',
            'subject' => 'required|string|min:3',
            'message' => 'required|string|min:10',
        ]);

        $adminEmails = $this->getAdminEmails();

        $html = "<h2>New Contact Message</h2>";
        $html .= "<p><strong>Name:</strong> {$request->name}</p>";
        $html .= "<p><strong>Email:</strong> {$request->email}</p>";
        $html .= "<p><strong>Subject:</strong> {$request->subject}</p>";
        $html .= "<p><strong>Message:</strong><br>{$request->message}</p>";

        try {
            Mail::html($request->email, function ($message) use ($adminEmails, $request, $html) {
                $message->to(explode(',', $adminEmails))
                    ->subject("New Contact Form Inquiry: {$request->subject}")
                    ->html($html);
            });
        } catch (\Exception $e) {
            // Email sending failed, but still accept the form
        }

        return response()->json(['success' => true, 'message' => 'Your message has been sent to the administration.']);
    }

    private function getAdminEmails()
    {
        $admins = User::whereIn('role', ['superadmin', 'admin'])->pluck('email')->filter()->implode(',');
        if ($admins) return $admins;

        $setting = Setting::where('key', 'general_settings')->first();
        if ($setting && isset($setting->value['email'])) return $setting->value['email'];

        return 'info.dpianalumniassociation@gmail.com';
    }
}
