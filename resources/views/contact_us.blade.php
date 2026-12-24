<?php
/*

type: layout
content_type: static
name: Contact us
position: 3
description: Human Resources consultation desk

*/

?>
@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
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
    body.HumanResources .hr-social { display: flex; gap: 21px; justify-content: center; }
    body.HumanResources .hr-social a { color: rgb(244, 162, 97); display: inline-flex; align-items: center; }
    body.HumanResources .hr-social .mdi,
    body.HumanResources .hr-social .mdi:before {
        font-family: "Material Design Icons";
        font-style: normal;
        font-weight: normal;
        font-size: 36px;
        line-height: 1;
        color: rgb(244, 162, 97);
    }
    body.HumanResources .hr-foot small { color: #fff; display: block; }
    body.HumanResources .hr-foot small.hr-copy { color: rgb(255, 170, 121); }
    body.HumanResources .hr-foot small.hr-create-row,
    body.HumanResources .hr-foot small.hr-create-row a {
        color: rgb(244, 162, 97);
        font-size: 16px;
    }
    body.HumanResources .hr-create-row {
        align-self: stretch;
        text-align: right;
        padding-right: 38px;
        box-sizing: border-box;
    }
    @media (min-width: 801px) {
        body.HumanResources .hr-foot {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            justify-items: center;
        }
        body.HumanResources .hr-book,
        body.HumanResources .hr-social { grid-column: 1 / -1; }
        body.HumanResources .hr-copy {
            grid-column: 1;
            justify-self: start;
            text-align: left;
            padding-left: 14px;
        }
        body.HumanResources .hr-create-row { grid-column: 2; justify-self: stretch; }
    }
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

    .hr-contact { max-width: 980px; margin: 0 auto; padding: 56px 28px 80px; }
    .hr-contact h1 { margin: 0 0 12px; font-size: 48px; font-weight: 500; color: #2b2b2b; }
    .hr-contact p { color: #4d4d4d; font-size: 16px; line-height: 1.6; }
    .hr-contact-grid { display: grid; grid-template-columns: 1.3fr 0.7fr; gap: 36px; margin-top: 28px; align-items: start; }
    .hr-contact label { display: block; font-size: 13px; margin: 0 0 6px; color: #333; }
    .hr-contact input, .hr-contact textarea { width: 100%; box-sizing: border-box; border: 1px solid #eadfd8; background: #fff; padding: 12px 14px; margin: 0 0 14px; font: inherit; color: #222; }
    .hr-contact button { background: #fb8f64; color: #fff; border: 0; min-height: 48px; padding: 0 22px; font-size: 15px; cursor: pointer; }
    .hr-contact-side { background: #fff4ee; padding: 22px 22px 8px; }
    .hr-contact-side h2 { margin: 0 0 8px; font-size: 22px; font-weight: 500; }
    .hr-contact-side a { color: #e06d3f; }
    @media (max-width: 800px) {
        .hr-contact { padding: 36px 16px 64px; }
        .hr-contact h1 { font-size: 32px; }
        .hr-contact-grid { grid-template-columns: 1fr; }
    }

/* mw-menu-close */
body.HumanResources #hr-menu:checked ~ .hr-burger { position: relative; }
body.HumanResources #hr-menu:checked ~ .hr-burger span { visibility: hidden; }
body.HumanResources #hr-menu:checked ~ .hr-burger::before {
    content: "\00d7";
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 34px;
    line-height: 1;
    font-weight: 300;
    pointer-events: none;
}

</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">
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
<section class="hr-contact" aria-label="Contact us">
    <h1>Contact us</h1>
    <p>Book a consultation with the Human Resources studio. Hiring plans, onboarding, and the questions that do not fit a job post all come through this desk.</p>
    <div class="hr-contact-grid">
        <form action="{{ site_url() }}" method="get">
            <label for="hr-contact-name">Name</label>
            <input id="hr-contact-name" type="text" name="name" placeholder="Your name">
            <label for="hr-contact-email">Work email</label>
            <input id="hr-contact-email" type="email" name="email" placeholder="you@company.com">
            <label for="hr-contact-note">What do you need?</label>
            <textarea id="hr-contact-note" name="note" rows="6" placeholder="A hiring plan, an onboarding review, or a question about the journal."></textarea>
            <button type="submit">Book a consultation</button>
        </form>
        <aside class="hr-contact-side">
            <h2>The desk</h2>
            <p>18 Market Street, fourth floor<br>Weekdays 09:00 to 17:30</p>
            <p>Email <a href="mailto:desk@humanresources.example">desk@humanresources.example</a><br>Phone <a href="tel:+15551201820">+1 555 120 1820</a></p>
            <p>The journal lives on the <a href="{{ site_url() }}blog">blog</a>. The orange bar above returns <a href="{{ site_url() }}">home</a>.</p>
        </aside>
    </div>
</section>

<footer class="hr-foot">
    <a class="hr-book" href="{{ site_url() }}">Book a consultation</a>
    <div class="hr-social">
        <a href="https://facebook.com/" aria-label="Facebook" target="_blank"><i class="mdi mdi-facebook mdi-36px"></i></a>
        <a href="https://twitter.com/" aria-label="Twitter" target="_blank"><i class="mdi mdi-twitter mdi-36px"></i></a>
        <a href="https://linkedin.com/in/" aria-label="LinkedIn" target="_blank"><i class="mdi mdi-linkedin mdi-36px"></i></a>
    </div>
    <small class="hr-copy">© All Rights Reserved.</small>
    <small class="hr-create-row"><a class="hr-create" href="https://microweber.com/">Create a website</a> with <a class="hr-create" href="https://microweber.org" target="_blank">Microweber</a></small>
</footer>
<script>
/* mw-menu-close */
(function () {
    var input = document.getElementById('hr-menu');
    var root = document.querySelector('.hr-top');
    var nav = document.querySelector('.hr-menu');
    if (!input || !root || !nav) return;
    var label = root.querySelector('label[for="hr-menu"]');
    function closeMenu() {
        input.checked = false;
        if (label) label.setAttribute('aria-label', 'Menu');
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!input.checked) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    input.addEventListener('change', function () {
        if (label) label.setAttribute('aria-label', input.checked ? 'Close menu' : 'Menu');
    });
})();
</script>

</div>
@endsection

