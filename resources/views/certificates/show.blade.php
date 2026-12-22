@extends('layouts.app')

@section('title', 'Certificate ' . $certificate->certificate_no)

@push('styles')
<style>
    /* One landscape A4 page, no browser margins, so no date/URL header or footer prints */
    @page { size: A4 landscape; margin: 0; }

    .cert-stage { container-type: inline-size; width: 100%; max-width: 1060px; margin: 0 auto; }

    .cert, .cert * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }

    .cert {
        display: flex;
        aspect-ratio: 297 / 210;
        width: 100%;
        box-sizing: border-box;
        padding: 2cqw;
        background: #fff;
        color: #1f2937;
        box-shadow: 0 0.6rem 1.6rem rgba(0, 0, 0, 0.15);
    }

    /* Navy outer frame */
    .cert-frame {
        display: flex;
        flex: 1;
        box-sizing: border-box;
        border: 0.8cqw solid #0b2a4a;
        padding: 0.6cqw;
    }

    /* Thin gold inner frame */
    .cert-inner {
        position: relative;
        display: flex;
        flex: 1;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
        border: 0.2cqw solid #b08d3c;
        background: #fffdf8;
        padding: 2cqw 5cqw;
        text-align: center;
    }

    /* Gold corner brackets */
    .corner { position: absolute; width: 3cqw; height: 3cqw; border: 0.45cqw solid #b08d3c; }
    .corner.tl { top: 1cqw; left: 1cqw; border-right: 0; border-bottom: 0; }
    .corner.tr { top: 1cqw; right: 1cqw; border-left: 0; border-bottom: 0; }
    .corner.bl { bottom: 1cqw; left: 1cqw; border-right: 0; border-top: 0; }
    .corner.br { bottom: 1cqw; right: 1cqw; border-left: 0; border-top: 0; }

    .cert-org {
        font-size: 1.3cqw;
        letter-spacing: 0.25em;
        text-transform: uppercase;
        color: #8a6d1f;
        margin-bottom: 1.4cqw;
    }

    .cert-title {
        font-family: Georgia, "Times New Roman", serif;
        font-size: 4cqw;
        font-weight: 600;
        line-height: 1.2;
        color: #0b2a4a;
        margin: 0 0 1.6cqw;
    }

    /* Gold line with a diamond in the middle */
    .cert-divider { position: relative; width: 22cqw; height: 0.2cqw; background: #b08d3c; margin: 0 auto 2cqw; }
    .cert-divider::after {
        content: "";
        position: absolute;
        top: 50%;
        left: 50%;
        width: 1cqw;
        height: 1cqw;
        background: #b08d3c;
        border: 0.3cqw solid #fffdf8;
        transform: translate(-50%, -50%) rotate(45deg);
    }

    .cert-line { font-size: 1.7cqw; color: #4b5563; margin: 0 0 0.8cqw; }

    .cert-name {
        font-family: Georgia, "Times New Roman", serif;
        font-size: 4.4cqw;
        font-weight: 600;
        line-height: 1.2;
        color: #0b2a4a;
        border-bottom: 0.2cqw solid #b08d3c;
        padding: 0 5cqw 0.4cqw;
        margin: 0.4cqw 0 1.8cqw;
    }

    .cert-event { font-size: 2.6cqw; font-weight: 700; line-height: 1.3; color: #0b2a4a; margin: 0.2cqw 0; }
    .cert-meta { font-size: 1.5cqw; color: #6b7280; margin: 0 0 2.4cqw; }

    .cert-footer {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: end;
        column-gap: 4cqw;
        width: 66cqw;
    }
    .foot-item { border-top: 0.15cqw solid #9aa1ab; padding-top: 0.7cqw; }
    .foot-label { font-size: 1.05cqw; letter-spacing: 0.12em; text-transform: uppercase; color: #6b7280; }
    .foot-value { font-size: 1.7cqw; font-weight: 600; color: #111827; }

    .cert-seal {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 8cqw;
        height: 8cqw;
        border-radius: 50%;
        border: 0.5cqw double #b08d3c;
        background: #fff;
        color: #b08d3c;
        font-size: 3.6cqw;
        line-height: 1;
    }

    .cert-verify { font-size: 1.05cqw; color: #6b7280; margin: 2cqw 0 0; }

    @media print {
        html, body {
            width: 297mm;
            height: 209mm;
            margin: 0 !important;
            padding: 0 !important;
            overflow: hidden;
            background: #fff !important;
        }
        body { display: block !important; min-height: 0 !important; }
        nav, footer, .no-print { display: none !important; }
        main.container { max-width: none !important; width: 297mm !important; margin: 0 !important; padding: 0 !important; }
        .cert-stage { width: 297mm; height: 209mm; max-width: none; margin: 0; }
        .cert { height: 100%; aspect-ratio: auto; box-shadow: none; }
    }
</style>
@endpush

@section('content')
<div class="no-print d-flex justify-content-between align-items-center mb-3">
    <a href="{{ auth()->user()->isAdmin() ? route('admin.certificates.index') : route('my.activity') }}">&larr; Back</a>
    <button type="button" class="btn btn-primary" onclick="window.print()">Print or save as PDF</button>
</div>

<div class="cert-stage">
    <div class="cert">
        <div class="cert-frame">
            <div class="cert-inner">
                <span class="corner tl"></span>
                <span class="corner tr"></span>
                <span class="corner bl"></span>
                <span class="corner br"></span>

                <div class="cert-org">Campus Volunteer Management System</div>
                <h1 class="cert-title">Certificate of Volunteer Service</h1>
                <div class="cert-divider"></div>

                <p class="cert-line">This is to certify that</p>
                <div class="cert-name">{{ $certificate->user->name }}</div>

                <p class="cert-line">
                    completed {{ rtrim(rtrim(number_format($hours, 2), '0'), '.') }} hours of volunteer service at
                </p>
                <p class="cert-event">{{ $certificate->event->title }}</p>
                <p class="cert-meta">
                    held on {{ $certificate->event->event_date->format('d F Y') }} at {{ $certificate->event->venue }}
                </p>

                <div class="cert-footer">
                    <div class="foot-item">
                        <div class="foot-label">Date of issue</div>
                        <div class="foot-value">{{ $certificate->issued_at->format('d F Y') }}</div>
                    </div>
                    <div class="cert-seal">&#9733;</div>
                    <div class="foot-item">
                        <div class="foot-label">Certificate number</div>
                        <div class="foot-value">{{ $certificate->certificate_no }}</div>
                    </div>
                </div>

                <p class="cert-verify">
                    Anyone can verify this certificate at {{ url('/verify') }} using the number above.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection