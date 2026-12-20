<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventRoleRequest;
use App\Models\Event;
use App\Models\EventRole;
use Illuminate\Http\RedirectResponse;

class EventRoleController extends Controller
{
    public function store(EventRoleRequest $request, Event $event): RedirectResponse
    {
        $event->roles()->create($request->validated());

        return back()->with('success', 'Role added.');
    }

    public function destroy(EventRole $role): RedirectResponse
    {
        if ($role->signups()->exists()) {
            return back()->with('error', 'This role already has signups, so it cannot be deleted.');
        }

        $role->delete();

        return back()->with('success', 'Role deleted.');
    }
}