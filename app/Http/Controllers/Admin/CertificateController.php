<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use App\Services\CertificateService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function __construct(private CertificateService $certificates)
    {
    }

    public function index(Request $request): View
    {
        $events = Event::orderByDesc('event_date')->get();

        // The event chosen in the dropdown, or the newest completed event
        $selected = $request->filled('event')
            ? $events->firstWhere('id', (int) $request->query('event'))
            : $events->first(fn (Event $event) => $event->status === EventStatus::Completed);

        $rows = $selected ? $this->certificates->report($selected) : collect();

        return view('admin.certificates.index', compact('events', 'selected', 'rows'));
    }

    public function store(Request $request, Event $event, User $user): RedirectResponse
    {
        try {
            $certificate = $this->certificates->issue($user, $event, $request->user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Certificate ' . $certificate->certificate_no . ' issued to ' . $user->name . '.');
    }
}    