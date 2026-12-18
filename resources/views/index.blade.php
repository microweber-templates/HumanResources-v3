@extends('templates.base::layouts.master')

@section('head')
<style>
    body.HumanResources .main.mw-main { position: relative; }
    body.HumanResources .hr-top {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        z-index: 6;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 22px 40px;
        background: transparent;
    }
    body.HumanResources a.hr-mark {
        color: #fb8f64;
        font-weight: 700;
        font-size: 32px;
        letter-spacing: 0.04em;
        text-decoration: none;
        line-height: 1;
    }
    body.HumanResources .hr-social { display: flex; align-items: center; gap: 14px; }
    body.HumanResources .hr-social a,
    body.HumanResources span.hr-en {
        color: #fb8f64;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        line-height: 1;
    }
    body.HumanResources .hr-social svg { width: 18px; height: 18px; fill: currentColor; display: block; }
    body.HumanResources span.hr-en {
        border: 1px solid #fb8f64;
        border-radius: 4px;
        padding: 3px 7px;
        font-size: 13px;
        font-weight: 700;
    }
    @media (max-width: 800px) {
        body.HumanResources .hr-top { padding: 16px 18px; }
        body.HumanResources a.hr-mark { font-size: 26px; }
        body.HumanResources .hr-social { gap: 10px; }
    }
</style>
@endsection

@section('content')
<header class="hr-top">
    <a class="hr-mark" href="{{ site_url() }}">HR</a>
    <nav class="hr-social" aria-label="Social">
        <a href="https://facebook.com/" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z"/></svg></a>
        <a href="https://twitter.com/" aria-label="Twitter"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7.4c-.6.3-1.2.4-1.9.5.7-.4 1.2-1 1.4-1.8-.6.4-1.3.7-2.1.8A3.3 3.3 0 0 0 12 9.3c0 .3 0 .5.1.8-2.7-.1-5.1-1.4-6.7-3.4-.3.5-.4 1-.4 1.6 0 1.1.6 2.1 1.5 2.7-.5 0-1-.2-1.5-.4 0 1.6 1.1 2.9 2.6 3.2-.3.1-.6.1-.9.1-.2 0-.4 0-.6-.1.4 1.3 1.6 2.2 3 2.3A6.6 6.6 0 0 1 4 17.6 9.3 9.3 0 0 0 9 19c6 0 9.3-5 9.3-9.3v-.4c.6-.5 1.2-1.1 1.7-1.9z"/></svg></a>
        <a href="https://youtube.com/" aria-label="YouTube"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23 12.2s0-3.2-.4-4.6c-.2-.9-.9-1.6-1.8-1.8C19.2 5.4 12 5.4 12 5.4s-7.2 0-8.8.4c-.9.2-1.6.9-1.8 1.8C1 9 1 12.2 1 12.2s0 3.2.4 4.6c.2.9.9 1.6 1.8 1.8 1.6.4 8.8.4 8.8.4s7.2 0 8.8-.4c.9-.2 1.6-.9 1.8-1.8.4-1.4.4-4.6.4-4.6zM9.8 15.5v-6.6l6.2 3.3-6.2 3.3z"/></svg></a>
        <a href="https://instagram.com/" aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7.4A4.6 4.6 0 1 0 12 16.6 4.6 4.6 0 0 0 12 7.4zm0 7.6a3 3 0 1 1 0-6 3 3 0 0 1 0 6zM17.8 7.1a1.1 1.1 0 1 1-2.2 0 1.1 1.1 0 0 1 2.2 0zM21.4 8.2a6.3 6.3 0 0 0-1.7-4.5 6.3 6.3 0 0 0-4.5-1.7c-1.8-.1-7.1-.1-8.9 0A6.3 6.3 0 0 0 1.8 3.7 6.3 6.3 0 0 0 .1 8.2c-.1 1.8-.1 7.1 0 8.9a6.3 6.3 0 0 0 1.7 4.5 6.3 6.3 0 0 0 4.5 1.7c1.8.1 7.1.1 8.9 0a6.3 6.3 0 0 0 4.5-1.7 6.3 6.3 0 0 0 1.7-4.5c.1-1.8.1-7.1 0-8.9zm-1.8 10.8a3.6 3.6 0 0 1-2 2c-1.4.6-4.7.4-6.2.4s-4.8.1-6.2-.4a3.6 3.6 0 0 1-2-2c-.6-1.4-.4-4.7-.4-6.2s-.1-4.8.4-6.2a3.6 3.6 0 0 1 2-2c1.4-.6 4.7-.4 6.2-.4s4.8-.1 6.2.4a3.6 3.6 0 0 1 2 2c.6 1.4.4 4.7.4 6.2s.2 4.8-.4 6.2z"/></svg></a>
        <span class="hr-en">EN</span>
    </nav>
</header>
<div class="edit" data-layout-container field="content" rel="content"></div>
@endsection

