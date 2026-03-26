<?php

namespace App\Http\Controllers\Communication;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Communication\Circular;
use App\Models\Communication\NotificationLog;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class CommunicationController extends Controller
{
    public function index()
    {
        return Inertia::render('Communication/Index', [
            'circulars' => Circular::with('creator')->latest()->get(),
            'notif_logs' => NotificationLog::latest()->limit(50)->get(),
        ]);
    }

    public function storeCircular(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'target_audience' => 'required|string', // 'all','staff','parents','students'
            'requires_acknowledgement' => 'boolean',
        ]);

        $validated['created_by'] = Auth::id();

        Circular::create($validated);

        return redirect()->route('communication.index')->with('success', 'Circular published successfully!');
    }

    public function sendQuickMessage(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:sms,email,push,whatsapp',
            'recipient_phone' => 'required_if:type,sms,whatsapp|nullable|string',
            'recipient_email' => 'required_if:type,email|nullable|email',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $validated['status'] = 'sent'; // Simulating send for now
        $validated['provider'] = 'System';

        NotificationLog::create($validated);

        return redirect()->route('communication.index')->with('success', 'Message sent successfully!');
    }
}
