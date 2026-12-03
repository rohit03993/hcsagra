@extends('layouts.app')

@section('seo')
    <title>Registration received — Horizon Competition School</title>
    <meta name="robots" content="noindex">
@endsection

@push('head')
    <style>
        .thanks { background: #fffdf5; color: #1b2740; }
        .thanks-band { background: linear-gradient(165deg, #0b3478 0%, #1454ad 55%, #0c3d8c 100%); color: #fff; padding: 48px 0 56px; }
        .thanks-card { width: min(640px, calc(100% - 28px)); margin: -28px auto 48px; background: #fff; border-radius: 16px; padding: 28px 22px 24px; box-shadow: 0 14px 34px rgba(12, 40, 90, .12); text-align: center; }
        .thanks-card h1 { margin: 0; font-size: clamp(1.7rem, 4vw, 2.2rem); letter-spacing: -.03em; line-height: 1.15; }
        .thanks-card p { margin: 14px 0 0; color: #3d4d63; font-size: 1.05rem; line-height: 1.55; }
        .thanks-card .when { margin-top: 16px; color: #0c3d8c; font-weight: 750; }
        .thanks-card .btn { display: inline-flex; align-items: center; justify-content: center; margin-top: 22px; min-height: 48px; padding: 0 18px; border-radius: 8px; background: #f5b400; color: #1a1400; font-weight: 800; text-decoration: none; }
    </style>
@endpush

@section('content')
    <div class="thanks">
        <div class="thanks-band"></div>
        <article class="thanks-card">
            <h1>Thank you. You are registered.</h1>
            <p>The Horizon team will contact you soon on the mobile number you entered. We will share the test time and centre. There is nothing to pay.</p>
            <p class="when">The scholarship test is on 15 December 2026.</p>
            <a class="btn" href="{{ route('scholarship') }}">Back to the scholarship page</a>
        </article>
    </div>
@endsection
