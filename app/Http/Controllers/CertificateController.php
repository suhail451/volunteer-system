<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Services\CertificateService;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function __construct(private CertificateService $certificates)
    {
    }

    public function show(Certificate $certificate): View
    {
        Gate::authorize('view', $certificate);

        $certificate->load(['user', 'event']);
        $hours = $this->certificates->hoursFor($certificate->user, $certificate->event);

        return view('certificates.show', compact('certificate', 'hours'));
    }
}