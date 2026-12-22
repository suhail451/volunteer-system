<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Services\CertificateService;
use Illuminate\Http\Request;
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

    /** Public page: anyone can check a certificate number. */
    public function verify(Request $request): View
    {
        $number = substr(strtoupper(trim((string) $request->query('number', ''))), 0, 40);
        $searched = $number !== '';

        $certificate = null;
        $hours = null;

        if ($searched) {
            $certificate = Certificate::with(['user', 'event'])
                ->where('certificate_no', $number)
                ->first();

            if ($certificate) {
                $hours = $this->certificates->hoursFor($certificate->user, $certificate->event);
            }
        }

        return view('certificates.verify', compact('number', 'searched', 'certificate', 'hours'));
    }
}