@extends('layouts.app')

@section('seo')
    <title>Super 30 Talent Scholarship Test 2026 — Horizon Competition School</title>
    <meta name="description" content="Register free for the Horizon Super 30 Talent Scholarship Test on 15 December 2026. Tuition fee scholarships for the 2027–28 session, Class 1 to 12 in the Agra district.">
    <link rel="canonical" href="{{ url()->current() }}">
@endsection

@push('head')
    <style>
        :root {
            --blue: #0c3d8c;
            --blue-2: #124a9e;
            --gold: #f5b400;
            --ink: #1b2740;
            --muted: #5d6b7c;
            --paper: #fffdf5;
            --line: #e6e1d6;
            --green: #1c9a45;
            --orange: #e36b12;
            --bronze: #c47a28;
        }
        .scholarship { color: var(--ink); line-height: 1.45; background: var(--paper); }
        #register { scroll-margin-top: 96px; }
        .scholarship * { box-sizing: border-box; }
        .sr { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; }
        .wrap { width: min(1120px, calc(100% - 28px)); margin-inline: auto; }
        .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 42px; padding: 0 14px; border: 0; border-radius: 6px; background: var(--gold); color: #1a1400; font: inherit; font-weight: 800; text-decoration: none; cursor: pointer; touch-action: manipulation; }
        .btn:hover { background: #ffc21a; }
        .hero { position: relative; overflow: hidden; background: linear-gradient(165deg, #0b3478 0%, #1454ad 48%, #0c3d8c 100%); color: #fff; padding: 28px 0 52px; }
        .hero::after { content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 64px; background: linear-gradient(transparent, var(--paper)); pointer-events: none; z-index: 1; }
        .hero-bg { position: absolute; top: -20px; right: -30px; width: min(340px, 72%); height: 250px; background: url('{{ asset('images/scholarship/hero-students.jpg') }}') 72% 40% / cover no-repeat; -webkit-mask-image: radial-gradient(ellipse at 68% 42%, #000 0%, transparent 68%); mask-image: radial-gradient(ellipse at 68% 42%, #000 0%, transparent 68%); pointer-events: none; }
        .hero-bg::after { content: ""; position: absolute; inset: 0; background: rgba(8, 36, 96, .38); mix-blend-mode: multiply; }
        .hero-grid { position: relative; z-index: 2; display: grid; gap: 18px; }
        .kicker { margin: 0; color: var(--gold); font-weight: 800; letter-spacing: .18em; font-size: 12px; display: flex; align-items: center; gap: 8px; }
        .kicker svg { flex: none; display: block; }
        .hero h1 { margin: 2px 0 0; font-size: clamp(3.4rem, 8vw, 5.6rem); line-height: .86; letter-spacing: -.04em; text-transform: uppercase; color: #fff; }
        .ribbon { display: inline-block; margin: 12px 0 0; background: var(--gold); color: #1a1400; font-weight: 800; font-size: 12px; letter-spacing: .08em; text-transform: uppercase; padding: 6px 10px; }
        .promise { margin: 16px 0 0; font-size: clamp(1.22rem, 2.2vw, 1.55rem); font-weight: 650; line-height: 1.45; letter-spacing: -.012em; }
        .promise span { position: relative; z-index: 0; color: #fff; font-weight: 800; padding: 0 .42em 0 .14em; }
        .promise span::before { content: ""; position: absolute; z-index: -1; left: 0; right: 0; top: 50%; height: .82em; transform: translateY(-46%); background: #f5b400; border-radius: 2px; }
        .chips { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin: 18px 0 0; padding: 0; list-style: none; }
        .chips li { background: #fff; color: var(--ink); border-radius: 14px; padding: 14px 8px 12px; text-align: center; box-shadow: 0 8px 18px rgba(6, 24, 64, .12); }
        .chip-100 { box-shadow: inset 0 4px 0 var(--gold), 0 10px 22px rgba(6, 24, 64, .16); }
        .chip-50 { box-shadow: inset 0 4px 0 #c5c9d1, 0 8px 18px rgba(6, 24, 64, .12); }
        .chip-25 { box-shadow: inset 0 4px 0 #d08a4a, 0 8px 18px rgba(6, 24, 64, .12); }
        .chips strong { display: block; font-size: clamp(1.55rem, 2.5vw, 2rem); line-height: .9; letter-spacing: -.03em; }
        .chip-100 strong { color: var(--green); }
        .chip-50 strong { color: var(--orange); }
        .chip-25 strong { color: var(--bronze); }
        .chips em { display: block; margin-top: 7px; font-style: normal; font-weight: 800; font-size: 12px; letter-spacing: .08em; text-transform: uppercase; color: var(--ink); white-space: nowrap; }
        .chip-100 em { color: #8a6400; }
        .chips span { display: block; margin-top: 4px; font-size: 12px; font-weight: 650; letter-spacing: 0; text-transform: none; color: #5d6b7c; }
        .offer-note { margin: 10px 0 0; color: #d5e2f5; font-size: 14px; font-weight: 650; }
        .meta { display: flex; flex-wrap: wrap; gap: 8px 16px; margin: 14px 0 0; padding: 0; list-style: none; font-size: 13.5px; font-weight: 700; }
        .meta svg { color: var(--gold); }
        .meta li { display: flex; align-items: center; gap: 6px; }
        .card { position: relative; z-index: 2; }
        @media (max-width: 1279px) {
            body:has(.scholarship) main { padding-bottom: 0; }
        }
        @media (max-width: 979px) {
            body:has(.scholarship) .site-fabs { display: none; }
        }
        .card { background: #fff; color: var(--ink); border-radius: 16px; padding: 16px; box-shadow: 0 14px 34px rgba(0,0,0,.18); }
        .card h2 { margin: 0; font-size: 1.55rem; letter-spacing: -.02em; }
        .hint { margin: 6px 0 14px; color: var(--muted); font-size: 13px; line-height: 1.4; }
        .field { margin-bottom: 10px; }
        .control { position: relative; }
        .control svg { position: absolute; left: 12px; top: 50%; width: 18px; height: 18px; transform: translateY(-50%); color: #8b95a3; pointer-events: none; }
        .control input, .control select { width: 100%; min-height: 46px; border: 1.5px solid #d5dde6; border-radius: 10px; padding: 10px 12px 10px 40px; font: inherit; font-size: 16px; background: #fff; color: var(--ink); }
        .control select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' stroke='%235c6b7a' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; background-size: 16px; }
        .control input:focus, .control select:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 0 3px rgba(245,180,0,.35); }
        .phone-line { display: flex; gap: 8px; align-items: stretch; }
        .phone-line .control { flex: 1; }
        .cc { position: absolute; left: 38px; top: 50%; transform: translateY(-50%); font-weight: 800; font-size: 15px; color: var(--ink); pointer-events: none; }
        .control input.phone { padding-left: 78px; }
        .code-btn { border: 0; border-radius: 10px; background: var(--blue); color: #fff; font: inherit; font-weight: 750; font-size: 13px; padding: 0 12px; cursor: pointer; white-space: nowrap; }
        .code-btn:disabled { opacity: .6; cursor: default; }
        .otp-note { margin: 4px 0 0; min-height: 1.2em; font-size: 13px; color: var(--muted); }
        .otp-note.bad { color: #b42318; font-weight: 650; }
        .otp-note.ok { color: var(--green); font-weight: 650; }
        .error { margin: 4px 0 0; color: #b42318; font-size: 13px; font-weight: 650; }
        .btn-block { width: 100%; min-height: 48px; text-transform: uppercase; letter-spacing: .03em; font-size: 14px; }
        .fine, .call { margin: 8px 0 0; text-align: center; color: var(--muted); font-size: 12px; }
        .call { display: block; font-weight: 750; color: var(--blue); }
        .hp { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0,0,0,0); }
        .section { padding: 48px 0; }
        .section h2, .faq-title { margin: 0; text-align: center; font-size: clamp(1.35rem, 4.6vw, 1.85rem); line-height: 1.2; }
        .section > .wrap > h2::after { content: ""; display: block; width: 46px; height: 3px; margin: 12px auto 0; border-radius: 99px; background: var(--gold); }
        .tone { background: linear-gradient(180deg, var(--paper) 0%, #eef4fb 14%, #eef4fb 86%, var(--paper) 100%); }
        .intro { margin: 10px auto 0; max-width: 42rem; text-align: center; color: var(--muted); font-size: 15px; }
        .tiers, .wings { display: grid; gap: 12px; margin-top: 20px; }
        .tier, .wing { background: #fff; border-radius: 16px; box-shadow: 0 8px 24px rgba(27,39,64,.06); }
        .tier { padding: 18px 12px 20px; text-align: center; border-top: 4px solid transparent; }
        .gold { border-top-color: var(--gold); box-shadow: 0 10px 28px rgba(245, 180, 0, .16); }
        .silver { border-top-color: #c5c9d1; }
        .bronze { border-top-color: #d08a4a; }
        .tier svg { width: 58px; height: 58px; }
        .tier strong { display: block; margin-top: 2px; font-size: 2.6rem; line-height: .95; letter-spacing: -.03em; }
        .tier em { display: block; margin-top: 6px; font-style: normal; font-weight: 750; font-size: 14px; }
        .tier span { display: inline-block; margin-top: 10px; color: var(--muted); font-size: 12px; font-weight: 800; letter-spacing: .03em; background: #f4f6f8; border-radius: 999px; padding: 4px 10px; }
        .gold span { background: #fff4cc; color: #8a6400; }
        .gold strong { color: var(--green); }
        .silver strong { color: var(--orange); }
        .bronze strong { color: var(--bronze); }
        .note { margin: 14px 0 0; text-align: center; color: var(--muted); font-size: 13px; }
        .wing { padding: 0; overflow: hidden; transition: transform .2s ease, box-shadow .2s ease; }
        .wing:hover { transform: translateY(-3px); box-shadow: 0 16px 34px rgba(27,39,64,.12); }
        .wing-photo { height: 190px; background-position: center 35%; background-size: cover; background-repeat: no-repeat; -webkit-mask-image: linear-gradient(#000 48%, transparent); mask-image: linear-gradient(#000 48%, transparent); }
        .wing-junior { background-position: center 28%; }
        .wing-senior { background-position: center 22%; }
        .wing-body { position: relative; margin-top: -18px; padding: 0 18px 20px; }
        .tag { display: inline-block; margin: 0; font-size: 11px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; border-radius: 999px; padding: 4px 9px; }
        .tag-green { color: #157a36; background: #e5f6eb; }
        .tag-blue { color: #0c3d8c; background: #e6efff; }
        .wing h3 { margin: 8px 0 0; font-size: 1.35rem; letter-spacing: .01em; line-height: 1.15; }
        .wing p { margin: 6px 0 0; color: var(--muted); font-size: 15px; }
        .wing ul { margin: 12px 0 0; padding: 0; list-style: none; }
        .wing li { display: flex; gap: 8px; align-items: flex-start; padding: 5px 0; font-weight: 650; font-size: 15px; }
        .wing li svg { flex: none; margin-top: 1px; width: 18px; height: 18px; padding: 2px; border-radius: 50%; background: #e5f6eb; color: var(--green); }
        .journey { display: grid; gap: 10px; margin-top: 22px; background: #e8f3ff; border-radius: 18px; padding: 12px; }
        .step { display: flex; gap: 12px; align-items: flex-start; background: #fff; border-radius: 14px; padding: 14px 12px; }
        .step-no { width: 42px; height: 42px; border-radius: 50%; background: var(--gold); color: #1a1400; display: grid; place-items: center; font-weight: 800; font-size: 1.15rem; flex: none; box-shadow: 0 0 0 6px rgba(245, 180, 0, .28); }
        .step h3 { margin: 2px 0 4px; font-size: 1.12rem; line-height: 1.2; }
        .step p { margin: 0; color: var(--muted); font-size: 13.5px; line-height: 1.45; }
        .mark { position: relative; z-index: 0; padding: 0 .16em; }
        .mark::before { content: ""; position: absolute; z-index: -1; left: 0; right: 0; top: 50%; height: .72em; transform: translateY(-42%); background: #ffe08a; border-radius: 2px; }
        .chev { display: none; color: #9db4d4; font-size: 28px; font-weight: 700; }
        .panel { display: grid; background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 28px rgba(27,39,64,.06); }
        .panel-photo { min-height: 210px; background-repeat: no-repeat; background-size: cover; background-position: center 30%; -webkit-mask-image: linear-gradient(#000 42%, transparent); mask-image: linear-gradient(#000 42%, transparent); }
        .panel-director { background-size: cover; background-position: center 18%; background-color: #f4f7fb; }
        .panel-copy { position: relative; margin-top: -36px; padding: 0 20px 22px; }
        .panel h2 { text-align: left; }
        .panel h2::after { content: ""; display: block; width: 46px; height: 3px; margin: 12px 0 0; border-radius: 99px; background: var(--gold); }
        .campus { position: relative; isolation: isolate; display: flex; align-items: flex-end; min-height: 400px; color: #fff; background: #0c3d8c url('{{ asset('images/scholarship/campus.jpg') }}') center 22% / cover no-repeat; padding: 36px 0 32px; }
        .campus::before { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, var(--paper), transparent 16%), linear-gradient(180deg, transparent 18%, rgba(8,32,78,.9)); }
        .campus-copy { position: relative; z-index: 1; max-width: 38rem; }
        .campus h2 { margin: 0; color: #fff; text-align: left; font-size: clamp(1.35rem, 4.6vw, 1.85rem); line-height: 1.2; }
        .campus h2::after { content: ""; display: block; width: 46px; height: 3px; margin: 12px 0 0; border-radius: 99px; background: var(--gold); }
        .campus p { margin: 12px 0 0; color: #e7eef9; max-width: 38rem; }
        .who { display: flex; flex-wrap: wrap; gap: 6px 10px; align-items: baseline; margin: 8px 0 0; }
        .who strong { color: #9a5b12; }
        .who span { color: var(--muted); font-size: 14px; font-weight: 700; }
        blockquote { margin: 12px 0 0; font-size: 1.02rem; line-height: 1.5; }
        blockquote::before { content: "“"; color: var(--gold); font-size: 2rem; line-height: 0; margin-right: 4px; }
        .faq-title { display: block; }
        .faqs { display: grid; gap: 10px; margin-top: 16px; max-width: 760px; margin-inline: auto; }
        details { background: #fff; border-radius: 10px; padding: 0 14px; box-shadow: 0 4px 14px rgba(27,39,64,.05); }
        summary { min-height: 52px; display: flex; align-items: center; justify-content: space-between; gap: 12px; cursor: pointer; font-weight: 700; list-style: none; }
        summary::-webkit-details-marker { display: none; }
        summary::after { content: ""; width: 8px; height: 8px; border-right: 2px solid #7d8da3; border-bottom: 2px solid #7d8da3; transform: rotate(45deg); flex: none; }
        details[open] summary::after { transform: rotate(-135deg); margin-top: 4px; }
        details p { margin: 0 0 14px; color: var(--muted); }
        .closer-wrap { background: var(--blue); margin-top: 0; }
        .closer { background: transparent; color: #fff; margin: 0; padding: 28px 0 26px; text-align: center; }
        .closer h2 { margin: 0; font-size: clamp(1.35rem, 5vw, 1.8rem); line-height: 1.15; }
        .closer-row { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 12px; margin-top: 16px; }
        .when { margin: 0; padding: 8px 14px; border-radius: 999px; border: 1px solid rgba(245, 180, 0, .75); background: rgba(255, 255, 255, .08); font-weight: 800; letter-spacing: .04em; white-space: nowrap; }
        .closer .btn { text-transform: uppercase; }
        .foot { margin: 12px 0 0; font-size: 13px; }
        .foot a { color: #fff; font-weight: 700; }
        .scholarship :focus-visible { outline: 3px solid var(--gold); outline-offset: 2px; }
        @media (min-width: 800px) {
            .tiers { grid-template-columns: repeat(3, 1fr); }
            .wings { grid-template-columns: 1fr 1fr; align-items: stretch; }
            .wing { display: grid; grid-template-columns: 168px 1fr; }
            .wing-photo { height: 100%; min-height: 220px; background-size: cover; -webkit-mask-image: linear-gradient(90deg, #000 42%, transparent); mask-image: linear-gradient(90deg, #000 42%, transparent); }
            .wing-body { margin-top: 0; padding: 20px 18px 20px 0; align-self: center; }
            .journey { grid-template-columns: 1fr auto 1fr auto 1fr; align-items: center; padding: 18px 20px; }
            .chev { display: block; text-align: center; }
            .panel { grid-template-columns: 0.9fr 1.1fr; align-items: stretch; }
            .panel-photo { min-height: 280px; -webkit-mask-image: linear-gradient(90deg, #000 52%, transparent); mask-image: linear-gradient(90deg, #000 52%, transparent); }
            .panel-director { background-size: cover; background-position: center 20%; -webkit-mask-image: linear-gradient(90deg, #000 64%, transparent); mask-image: linear-gradient(90deg, #000 64%, transparent); }
            .panel-copy { margin-top: 0; padding: 32px 32px 32px 8px; display: flex; flex-direction: column; justify-content: center; }
            .campus { align-items: center; min-height: 340px; padding: 72px 0; }
            .campus::before { background: linear-gradient(180deg, var(--paper), transparent 14%, transparent 88%, var(--paper)), linear-gradient(90deg, rgba(8,32,78,.92) 0%, rgba(8,32,78,.62) 46%, rgba(8,32,78,.16) 100%); }
        }
        @media (min-width: 980px) {
            .hero { padding: 56px 0 84px; }
            .hero-bg { top: 0; bottom: 48px; left: 28%; right: 220px; width: auto; height: auto; background-position: 68% 45%; -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 18%, #000 70%, transparent 100%); mask-image: linear-gradient(90deg, transparent 0%, #000 18%, #000 70%, transparent 100%); }
            .hero-grid { grid-template-columns: minmax(0, 1fr) 340px; align-items: center; gap: 48px; }
            .card { padding: 18px; }
            .closer { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; width: min(1120px, calc(100% - 48px)); margin-inline: auto; padding: 22px 0; }
            .closer h2 { grid-column: 2; grid-row: 1; }
            .closer-row { display: contents; }
            .when { grid-column: 1; grid-row: 1; justify-self: start; }
            .closer .btn { grid-column: 3; grid-row: 1; justify-self: end; }
            .foot { margin: 0; }
        }
        @media (max-width: 799px) {
            .section { padding: 36px 0; }
            .tiers { gap: 10px; }
            .tier { display: flex; align-items: center; gap: 12px; text-align: left; padding: 12px 14px; }
            .tier svg { width: 46px; height: 46px; flex: none; }
            .tier-copy { flex: 1; min-width: 0; }
            .tier strong { margin: 0; font-size: 1.85rem; }
            .tier em { margin-top: 1px; font-size: 13px; }
            .tier span { margin: 0; flex: none; }
            .panel-photo { min-height: 220px; }
            .panel-director { background-position: center 8%; }
            .panel-copy { margin-top: -24px; padding: 0 16px 18px; }
            .campus { display: block; min-height: 0; padding: 0 0 22px; background: #0b3478; }
            .campus::before { position: relative; inset: auto; display: block; height: 190px; background: url('{{ asset('images/scholarship/campus.jpg') }}') center 18% / cover no-repeat; -webkit-mask-image: linear-gradient(#000 64%, transparent); mask-image: linear-gradient(#000 64%, transparent); }
            .campus-copy { padding-top: 2px; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .wing { transition: none; }
            .wing:hover { transform: none; }
        }
    </style>
@endpush

@section('content')
<div class="scholarship" id="top">
        <section class="hero">
            <div class="hero-bg" aria-hidden="true"></div>
            <div class="wrap hero-grid">
                <div>
                    <p class="kicker">
                        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#f5b400" d="M12 5.2a4.2 4.2 0 0 1 4.2 4.2V11H7.8v-1.6A4.2 4.2 0 0 1 12 5.2z"/><path stroke="#f5b400" stroke-width="1.7" stroke-linecap="round" d="M12 2.2v1.5M6.1 4.6l1.1 1.1M17.9 4.6l-1.1 1.1"/><path stroke="#f5b400" stroke-width="2" stroke-linecap="round" d="M3 15.2h18M6.2 18.6h11.6"/></svg>
                        HORIZON
                    </p>
                    <h1>Super 30</h1>
                    <p class="ribbon">Talent Scholarship Test 2026</p>
                    <p class="promise">Your child's talent deserves a chance.<br><span>Let money never be the barrier.</span></p>
                    <ul class="chips">
                        <li class="chip-100"><strong>100%</strong><em>Fees Off</em><span>10 students</span></li>
                        <li class="chip-50"><strong>50%</strong><em>Fees Off</em><span>10 students</span></li>
                        <li class="chip-25"><strong>25%</strong><em>Fees Off</em><span>10 students</span></li>
                    </ul>
                    <p class="offer-note">On tuition fees, for the 2027–28 session.</p>
                    <ul class="meta">
                        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>15 December 2026</li>
                        <li><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2.8 1.5 8.2 12 13.6l8.2-4.2V16h2.1V8.2L12 2.8z"/><path fill="currentColor" d="M6.2 12.4v3.1c0 2.1 2.6 3.7 5.8 3.7s5.8-1.6 5.8-3.7v-3.1L12 15.6 6.2 12.4z"/></svg>Class 1–12</li>
                        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s7-5.4 7-11a7 7 0 10-14 0c0 5.6 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>Agra District</li>
                    </ul>
                    <a class="btn" href="#register" style="margin-top:16px">Free Registration</a>
                </div>
                <div class="card" id="register">
                        <h2>Register Your Child</h2>
                        <p class="hint">Complete the form to register your interest in the scholarship test.</p>
                        <form id="scholarship-form" method="post" action="{{ route('scholarship.store') }}">
                            @csrf
                            <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                            <div class="field">
                                <label class="sr" for="parent_name">Parent's name</label>
                                <div class="control">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="3"/><path d="M5 19c1.5-3 4-4.5 7-4.5S17.5 16 19 19"/></svg>
                                    <input id="parent_name" name="parent_name" type="text" value="{{ old('parent_name') }}" required maxlength="120" autocomplete="name" placeholder="Parent's Name" enterkeyhint="next">
                                </div>
                                @error('parent_name')<p class="error">{{ $message }}</p>@enderror
                            </div>
                            <div class="field">
                                <label class="sr" for="student_name">Student's name</label>
                                <div class="control">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="3"/><path d="M4 20c1.2-3 3.6-4.5 8-4.5s6.8 1.5 8 4.5"/></svg>
                                    <input id="student_name" name="student_name" type="text" value="{{ old('student_name') }}" required maxlength="120" autocomplete="off" placeholder="Student's Name" enterkeyhint="next">
                                </div>
                                @error('student_name')<p class="error">{{ $message }}</p>@enderror
                            </div>
                            <div class="field">
                                <label class="sr" for="phone">WhatsApp number</label>
                                <div class="phone-line">
                                    <div class="control">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg>
                                        <span class="cc">+91</span>
                                        <input id="phone" class="phone" name="phone" type="text" inputmode="numeric" value="{{ old('phone') }}" required minlength="10" maxlength="10" autocomplete="tel-national" placeholder="10-digit WhatsApp number" pattern="[6-9][0-9]{9}" enterkeyhint="next">
                                    </div>
                                    <button class="code-btn" id="send-otp" type="button">Send code</button>
                                </div>
                                <p class="otp-note" id="otp-note" role="status"></p>
                                @error('phone')<p class="error">{{ $message }}</p>@enderror
                            </div>
                            <div class="field">
                                <label class="sr" for="otp">WhatsApp code</label>
                                <div class="control">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z"/></svg>
                                    <input id="otp" name="otp" type="text" inputmode="numeric" value="{{ old('otp') }}" required minlength="4" maxlength="4" autocomplete="one-time-code" placeholder="4-digit WhatsApp code" pattern="[0-9]{4}" enterkeyhint="next">
                                </div>
                                @error('otp')<p class="error">{{ $message }}</p>@enderror
                            </div>
                            <div class="field">
                                <label class="sr" for="class_applying">Current class</label>
                                <div class="control">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
                                    <select id="class_applying" name="class_applying" required>
                                        <option value="">Current Class</option>
                                        @foreach ($classes as $class)
                                            <option value="{{ $class }}" @selected(old('class_applying') === $class)>{{ $class }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('class_applying')<p class="error">{{ $message }}</p>@enderror
                            </div>
                            <div class="field">
                                <label class="sr" for="state">State</label>
                                <div class="control">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s7-5.4 7-11a7 7 0 10-14 0c0 5.6 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                    <select id="state" name="state" required>
                                        <option value="">Select state</option>
                                        @foreach (array_keys($places) as $stateName)
                                            <option value="{{ $stateName }}" @selected(old('state', 'Uttar Pradesh') === $stateName)>{{ $stateName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('state')<p class="error">{{ $message }}</p>@enderror
                            </div>
                            <div class="field">
                                <label class="sr" for="city">City</label>
                                <div class="control">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 20h16M6 20V9l6-4 6 4v11M10 20v-5h4v5"/></svg>
                                    <select id="city" name="city" required>
                                        <option value="">Select city</option>
                                    </select>
                                </div>
                                @error('city')<p class="error">{{ $message }}</p>@enderror
                            </div>
                            <button class="btn btn-block" type="submit">Submit Free Registration</button>
                            @php
                                $phoneDigits = preg_replace('/\D+/', '', (string) ($settings->phone ?? ''));
                                $showPhone = filled($settings->phone ?? null) && ! str_contains($phoneDigits, '9876543210');
                                $showWhatsapp = filled($settings->whatsapp_url ?? null) && ! str_contains((string) $settings->whatsapp_url, '919876543210');
                            @endphp
                            @if ($showPhone)
                                <a class="call" href="tel:{{ $phoneDigits }}">Or call {{ $settings->phone }}</a>
                            @endif
                            @if ($showWhatsapp)
                                <a class="call" href="{{ $settings->whatsapp_url }}" target="_blank" rel="noopener">WhatsApp the school</a>
                            @endif
                        </form>
                </div>
            </div>
        </section>

        <section class="section" id="scholarships">
            <div class="wrap">
                <h2>30 Students. 3 Scholarship Categories. One Big Opportunity.</h2>
                <p class="intro">Every child deserves the opportunity to learn and achieve their dreams. Through Horizon Super 30, we aim to identify talented students and support their educational journey through tuition fee scholarships.</p>
                <div class="tiers">
                    <article class="tier gold">
                        <svg viewBox="0 0 64 64" aria-hidden="true"><path d="M18 16h8l-2 10h-8zM46 16h-8l2 10h8z" fill="#f6c445"/><path d="M24 16h16v6a8 8 0 01-16 0z" fill="#f5b400"/><path d="M30 30h4v8h-4z" fill="#e2a200"/><path d="M22 38h20l-2 6H24z" fill="#f0b429"/><path d="M20 46h24v5H20z" fill="#d89b10"/></svg>
                        <div class="tier-copy"><strong>100%</strong><em>Fees Off</em></div>
                        <span>10 Students</span>
                    </article>
                    <article class="tier silver">
                        <svg viewBox="0 0 64 64" aria-hidden="true"><path d="M18 16h8l-2 10h-8zM46 16h-8l2 10h8z" fill="#d5d8de"/><path d="M24 16h16v6a8 8 0 01-16 0z" fill="#c5c9d1"/><path d="M30 30h4v8h-4z" fill="#aeb4be"/><path d="M22 38h20l-2 6H24z" fill="#b7bcc6"/><path d="M20 46h24v5H20z" fill="#8e96a3"/></svg>
                        <div class="tier-copy"><strong>50%</strong><em>Fees Off</em></div>
                        <span>10 Students</span>
                    </article>
                    <article class="tier bronze">
                        <svg viewBox="0 0 64 64" aria-hidden="true"><path d="M18 16h8l-2 10h-8zM46 16h-8l2 10h8z" fill="#e0a15c"/><path d="M24 16h16v6a8 8 0 01-16 0z" fill="#d08a4a"/><path d="M30 30h4v8h-4z" fill="#b87438"/><path d="M22 38h20l-2 6H24z" fill="#c4843e"/><path d="M20 46h24v5H20z" fill="#9a6230"/></svg>
                        <div class="tier-copy"><strong>25%</strong><em>Fees Off</em></div>
                        <span>10 Students</span>
                    </article>
                </div>
                <p class="note">The cut is on tuition fees for the 2027–28 session. 100% fees off also needs an economic eligibility check.</p>
            </div>
        </section>

        <section class="section tone" id="exam">
            <div class="wrap">
                <h2>From Class 1 to Class 12. Every Talent Deserves an Opportunity.</h2>
                <div class="wings">
                    <article class="wing">
                        <div class="wing-photo wing-junior" style="background-image: url('{{ asset('images/scholarship/junior.jpg') }}')" role="img" aria-label="Junior student"></div>
                        <div class="wing-body">
                            <p class="tag tag-green">Junior Wing · Classes 1–4</p>
                            <h3>HORIZON LITTLE GENIUS</h3>
                            <p>Discover the little genius within your child.</p>
                            <ul>
                                <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>Mental Maths</li>
                                <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>Logical Reasoning</li>
                                <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>English Skills</li>
                                <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>Creativity &amp; Problem Solving</li>
                            </ul>
                        </div>
                    </article>
                    <article class="wing">
                        <div class="wing-photo wing-senior" style="background-image: url('{{ asset('images/scholarship/senior.png') }}')" role="img" aria-label="Senior students"></div>
                        <div class="wing-body">
                            <p class="tag tag-blue">Senior Wing · Classes 5–12</p>
                            <h3>HORIZON FUTURE ACHIEVERS</h3>
                            <p>Build a strong foundation for tomorrow’s achievers.</p>
                            <ul>
                                <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>IIT-JEE Foundation</li>
                                <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>NEET Foundation</li>
                                <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>Government Job Foundation</li>
                                <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>Olympiad &amp; Competitive Aptitude</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="wrap">
                <h2>Your Child's Scholarship Journey Starts Here.</h2>
                <div class="journey">
                    <article class="step">
                        <span class="step-no">1</span>
                        <div>
                            <h3>Register for <span class="mark">FREE</span></h3>
                            <p>Fill in the online registration form with your child's details.</p>
                        </div>
                    </article>
                    <span class="chev" aria-hidden="true">›</span>
                    <article class="step">
                        <span class="step-no">2</span>
                        <div>
                            <h3>Appear for the Test</h3>
                            <p>Participate in the Horizon Super 30 test on 15 December 2026.</p>
                        </div>
                    </article>
                    <span class="chev" aria-hidden="true">›</span>
                    <article class="step">
                        <span class="step-no">3</span>
                        <div>
                            <h3>Scholarship Selection</h3>
                            <p>Students will be selected class-wise based on merit and applicable conditions.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" id="about">
            <div class="wrap">
                <article class="panel">
                    <div class="panel-photo panel-director" style="background-image: url('{{ asset('images/scholarship/director.png') }}')" role="img" aria-label="Dr. Ankur Kabra"></div>
                    <div class="panel-copy">
                        <h2>A Message from Our Director</h2>
                        <p class="who"><strong>Dr. Ankur Kabra</strong><span>27 Years of Teaching Experience</span></p>
                        <blockquote>At Horizon, we believe that talent should never be limited by financial circumstances. Through Horizon Super 30, we want to recognize talented students and support their journey towards a brighter future.</blockquote>
                    </div>
                </article>
            </div>
        </section>

        <section class="campus" id="campus" aria-label="Horizon Competition School campus">
            <div class="wrap campus-copy">
                <h2>Building Strong Foundations. Shaping Bright Futures.</h2>
                <p>At Horizon Competition School, we believe in nurturing talent, strengthening academic foundations and helping students move confidently towards their goals. With a focus on academic learning, competitive exam preparation and student development, Horizon provides the guidance and opportunities students need to grow.</p>
            </div>
        </section>

        <section class="section" id="faq">
            <div class="wrap">
                <h2 class="faq-title">Frequently Asked Questions</h2>
                <div class="faqs">
                    <details name="scholarship-faq">
                        <summary>Who can participate in Horizon Super 30?</summary>
                        <p>Students studying in Class 1 to Class 12 in the Agra district. Register each child separately.</p>
                    </details>
                    <details name="scholarship-faq">
                        <summary>Is registration free?</summary>
                        <p>Yes. Registration and the test are free. You do not pay anything on this page.</p>
                    </details>
                    <details name="scholarship-faq">
                        <summary>How many students will receive scholarships?</summary>
                        <p>30 students. Ten get 100% fees off, ten get 50% fees off, and ten get 25% fees off. The cut is on tuition fees.</p>
                    </details>
                    <details name="scholarship-faq">
                        <summary>Is the 100% scholarship available to everyone?</summary>
                        <p>No. Ten students can receive it. Selection is by merit in each class, and the 100% waiver also needs an economic eligibility check.</p>
                    </details>
                    <details name="scholarship-faq">
                        <summary>How long will the scholarship remain valid?</summary>
                        <p>For the 2027–28 session, on the school’s applicable terms.</p>
                    </details>
                    <details name="scholarship-faq">
                        <summary>When is the scholarship test?</summary>
                        <p>15 December 2026. After you register, the school will call you with the time and centre.</p>
                    </details>
                </div>
            </div>
        </section>

    <div class="closer-wrap">
        <section class="closer wrap">
            <h2>Talent Has No Limits.<br>Opportunity Shouldn't Either.</h2>
            <div class="closer-row">
                <p class="when">15 December 2026</p>
                <a class="btn" href="#register">Register Your Child Now →</a>
            </div>
        </section>
    </div>
    <script>
        (function () {
            var places = @json($places);
            var state = document.getElementById('state');
            var city = document.getElementById('city');
            var chosenCity = @json(old('city'));

            function fillCities() {
                var names = places[state.value] || [];
                city.innerHTML = '';
                var first = document.createElement('option');
                first.value = '';
                first.textContent = 'Select city';
                city.appendChild(first);
                names.forEach(function (name) {
                    var option = document.createElement('option');
                    option.value = name;
                    option.textContent = name;
                    if (name === chosenCity) option.selected = true;
                    city.appendChild(option);
                });
            }

            state.addEventListener('change', function () {
                chosenCity = '';
                fillCities();
            });
            fillCities();

            var form = document.getElementById('scholarship-form');
            var sendCode = document.getElementById('send-otp');
            var phone = document.getElementById('phone');
            var note = document.getElementById('otp-note');
            if (sendCode && phone && note && form) {
                sendCode.addEventListener('click', function () {
                    var digits = (phone.value || '').replace(/\D/g, '');
                    if (!/^[6-9]\d{9}$/.test(digits)) {
                        note.textContent = 'Enter a 10-digit WhatsApp number.';
                        note.className = 'otp-note bad';
                        return;
                    }
                    sendCode.disabled = true;
                    note.textContent = 'Sending the code…';
                    note.className = 'otp-note';
                    fetch(@json(route('scholarship.otp')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value
                        },
                        body: JSON.stringify({ phone: digits })
                    }).then(function (response) {
                        return response.json().then(function (body) {
                            return { ok: response.ok, body: body };
                        });
                    }).then(function (result) {
                        var message = result.body && result.body.message ? result.body.message : '';
                        note.textContent = message || (result.ok ? 'Code sent on WhatsApp.' : 'Could not send the code.');
                        note.className = result.ok ? 'otp-note ok' : 'otp-note bad';
                    }).catch(function () {
                        note.textContent = 'Could not send the code. Please try again.';
                        note.className = 'otp-note bad';
                    }).finally(function () {
                        sendCode.disabled = false;
                    });
                });
            }
            if (!form) return;
            form.addEventListener('submit', function () {
                var button = form.querySelector('[type="submit"]');
                if (!button) return;
                button.disabled = true;
                button.textContent = 'Sending…';
            });
        })();
    </script>
</div>
@endsection
