@extends('templates.base::layouts.master')

@section('head')
<style>
    body.HumanResources .hr-top {
        position: relative;
        z-index: 6;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 73px;
        padding: 0 28px;
        background: #fb8f64;
    }
    body.HumanResources a.hr-mark {
        color: #fff;
        font-weight: 700;
        font-size: 36px;
        letter-spacing: 0.02em;
        text-decoration: none;
        line-height: 1;
    }
    body.HumanResources .hr-menu-input { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
    body.HumanResources .hr-burger {
        width: 42px;
        height: 42px;
        display: inline-flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        margin: 0;
    }
    body.HumanResources .hr-burger span { display: block; width: 22px; height: 2px; background: #fff; }
    body.HumanResources .hr-menu {
        display: none;
        position: absolute;
        top: 73px;
        right: 0;
        margin: 0;
        padding: 12px 18px;
        list-style: none;
        background: #fb8f64;
    }
    body.HumanResources #hr-menu:checked ~ .hr-menu { display: block; }
    body.HumanResources .hr-menu a { color: #fff; text-decoration: none; display: block; padding: 6px 0; }
    body.HumanResources h1.header-section-title { color: #fff !important; font-size: 64px !important; }
    body.HumanResources .mw-layout-dark-background .header-section-p { color: #fff; }
    body.HumanResources .hr-foot {
        background: #161616;
        display: flex;
        justify-content: center;
        gap: 22px;
        padding: 28px 16px;
    }
    body.HumanResources .hr-foot a { color: #fff; display: inline-flex; }
    body.HumanResources .hr-foot svg { width: 28px; height: 28px; fill: currentColor; display: block; }
    @media (max-width: 800px) {
        body.HumanResources .hr-top { min-height: 81px; padding: 0 16px; }
        body.HumanResources a.hr-mark { font-size: 32px; color: #fff; }
        body.HumanResources h1.header-section-title { font-size: 32px !important; }
        body.HumanResources .hr-menu { top: 81px; }
    }
</style>
@endsection

@section('content')
<header class="hr-top">
    <a class="hr-mark" href="{{ site_url() }}">HR</a>
    <input class="hr-menu-input" id="hr-menu" type="checkbox" aria-label="Menu">
    <label class="hr-burger" for="hr-menu" aria-label="Menu"><span></span><span></span><span></span></label>
    <ul class="hr-menu">
        <li><a href="{{ site_url() }}">Home</a></li>
        <li><a href="{{ site_url() }}blog">Blog</a></li>
        <li><a href="{{ site_url() }}contact-us">Contact us</a></li>
    </ul>
</header>
<div class="edit" data-layout-container field="content" rel="content"></div>
<footer class="hr-foot">
    <a href="https://facebook.com/" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z"/></svg></a>
    <a href="https://twitter.com/" aria-label="Twitter"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7.4c-.6.3-1.2.4-1.9.5.7-.4 1.2-1 1.4-1.8-.6.4-1.3.7-2.1.8A3.3 3.3 0 0 0 12 9.3c0 .3 0 .5.1.8-2.7-.1-5.1-1.4-6.7-3.4-.3.5-.4 1-.4 1.6 0 1.1.6 2.1 1.5 2.7-.5 0-1-.2-1.5-.4 0 1.6 1.1 2.9 2.6 3.2-.3.1-.6.1-.9.1-.2 0-.4 0-.6-.1.4 1.3 1.6 2.2 3 2.3A6.6 6.6 0 0 1 4 17.6 9.3 9.3 0 0 0 9 19c6 0 9.3-5 9.3-9.3v-.4c.6-.5 1.2-1.1 1.7-1.9z"/></svg></a>
</footer>
@endsection

