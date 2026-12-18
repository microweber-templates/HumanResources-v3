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
        font-weight: 400;
        font-size: 39px;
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
    body.HumanResources h1.header-section-title { color: #fff !important; font-size: 64px !important; text-align: center !important; }
    body.HumanResources .mw-layout-dark-background .header-section-p { color: #fff; text-align: center !important; }
    body.HumanResources #mw-element-1742388608651,
    body.HumanResources #mw-element-1742388608651.text-start,
    body.HumanResources #mw-element-1742396115468,
    body.HumanResources #mw-element-1742309285179 {
        text-align: center !important;
        margin-left: auto !important;
        margin-right: auto !important;
        float: none !important;
    }
    body.HumanResources [id*="1742309285178-btn"] { text-align: center !important; }
    body.HumanResources [id*="1742309285178-btn"] .btn,
    body.HumanResources [id*="1742309285178-btn"] button {
        width: 213px !important;
        min-width: 213px !important;
        max-width: 213px !important;
        height: 48px !important;
        min-height: 48px !important;
        max-height: 48px !important;
        padding: 0 !important;
        margin-left: auto !important;
        margin-right: auto !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
    }
    body.HumanResources .edit > .module-layouts:first-child section.section {
        height: 800px !important;
        min-height: 800px !important;
        max-height: 800px !important;
        overflow: hidden;
    }
    body.HumanResources .edit > .module-layouts:first-child section.section img {
        width: 100%;
        height: 800px !important;
        object-fit: cover;
    }
    body.HumanResources h1.element:not(.header-section-title),
    body.HumanResources h2.element { font-size: 44px !important; }
    body.HumanResources h3.element:not(.fx-deactivate) { font-size: 32px !important; }
    body.HumanResources .fx-deactivate,
    body.HumanResources .fx-deactivate span,
    body.HumanResources .fx-deactivate font {
        font-size: 48px !important;
        line-height: 1.2 !important;
        white-space: nowrap !important;
    }
    body.HumanResources #mw-module-1742310048084 section {
        overflow: hidden !important;
        background: #111 url("/templates/humanresources/img/content/presenter-workshop.jpg") center/cover no-repeat;
    }
    body.HumanResources #mw-element-1742311279870 {
        position: static !important;
        left: auto !important;
        top: auto !important;
        transform: none !important;
        width: auto !important;
        max-width: none !important;
        text-align: center !important;
    }
    body.HumanResources #mw-element-1742311279870 font {
        display: inline-block !important;
        position: relative !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        white-space: nowrap !important;
    }
    body.HumanResources .module-testimonials,
    body.HumanResources .mw-testimonials-skin-9,
    body.HumanResources .slick-arrows-1,
    body.HumanResources .slickslider {
        position: relative !important;
        overflow: hidden !important;
        max-width: 100%;
    }
    body.HumanResources .swiper-button-next,
    body.HumanResources .slick-next { right: 8px !important; left: auto !important; }
    body.HumanResources .swiper-button-prev,
    body.HumanResources .slick-prev { left: 8px !important; right: auto !important; }
    body.HumanResources a[href^="mailto:"] { color: rgb(251, 143, 100) !important; }
    body.HumanResources .hr-foot {
        background: #161616;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 18px;
        padding: 36px 16px 28px;
        text-align: center;
    }
    body.HumanResources a.hr-book {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 217px;
        height: 48px;
        background: rgb(244, 162, 97);
        color: #fff;
        text-decoration: none;
        border-radius: 2px;
    }
    body.HumanResources .hr-social { display: flex; gap: 18px; justify-content: center; }
    body.HumanResources .hr-social a { color: rgb(244, 162, 97); display: inline-flex; }
    body.HumanResources .hr-foot svg { width: 28px; height: 28px; fill: currentColor; display: block; }
    body.HumanResources .hr-foot small { color: #fff; display: block; }
    body.HumanResources a.hr-create { color: rgb(244, 162, 97); }
    @media (max-width: 800px) {
        body.HumanResources .hr-top { min-height: 81px; padding: 0 16px 0 0; }
        body.HumanResources a.hr-mark { font-size: 39px; font-weight: 400; color: #fff; margin-left: -2px; }
        body.HumanResources h1.header-section-title { font-size: 32px !important; }
        body.HumanResources .hr-menu { top: 81px; }
        body.HumanResources .edit > .module-layouts:first-child section.section,
        body.HumanResources .edit > .module-layouts:first-child section.section img {
            height: 744px !important;
            min-height: 744px !important;
            max-height: 744px !important;
        }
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
    <a class="hr-book" href="{{ site_url() }}">Book a consultation</a>
    <div class="hr-social">
        <a href="https://facebook.com/" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z"/></svg></a>
        <a href="https://twitter.com/" aria-label="Twitter"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7.4c-.6.3-1.2.4-1.9.5.7-.4 1.2-1 1.4-1.8-.6.4-1.3.7-2.1.8A3.3 3.3 0 0 0 12 9.3c0 .3 0 .5.1.8-2.7-.1-5.1-1.4-6.7-3.4-.3.5-.4 1-.4 1.6 0 1.1.6 2.1 1.5 2.7-.5 0-1-.2-1.5-.4 0 1.6 1.1 2.9 2.6 3.2-.3.1-.6.1-.9.1-.2 0-.4 0-.6-.1.4 1.3 1.6 2.2 3 2.3A6.6 6.6 0 0 1 4 17.6 9.3 9.3 0 0 0 9 19c6 0 9.3-5 9.3-9.3v-.4c.6-.5 1.2-1.1 1.7-1.9z"/></svg></a>
        <a href="https://linkedin.com/" aria-label="LinkedIn"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 9H4V20h2.5V9zM5.2 4C4.3 4 3.6 4.7 3.6 5.5S4.3 7 5.2 7 6.9 6.3 6.9 5.5 6.2 4 5.2 4zM20 20h-2.5v-5.6c0-1.6-.6-2.6-2-2.6-1 0-1.6.7-1.9 1.4-.1.2-.1.6-.1.9V20H11V9h2.4v1.5c.4-.7 1.4-1.8 3.3-1.8 2.4 0 4.3 1.6 4.3 5.1V20z"/></svg></a>
    </div>
    <small>© All Rights Reserved.</small>
    <small><a class="hr-create" href="https://microweber.com/">Create a website</a></small>
</footer>
@endsection

