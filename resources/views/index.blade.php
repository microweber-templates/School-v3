@extends('templates.base::layouts.master')

@section('head')
<style>
.header-background > .container-fluid {
    position: static !important;
}
.header-background img.logo-image {
    position: absolute;
    left: 18px;
    top: 40px;
    width: 74px !important;
    height: 50px !important;
    max-width: 74px;
    max-height: 50px;
}
@media (max-width: 991px) {
    .header-background img.logo-image { left: -2px; top: 44px; }
    .header-background .mw-vhmbgr-wrapper {
        width: 25px !important;
        height: 25px !important;
        min-width: 25px !important;
        min-height: 25px !important;
        max-width: 25px !important;
        max-height: 25px !important;
        padding: 0 !important;
    }
}
.school-foot {
    background: rgb(19, 82, 8);
    color: rgb(255, 255, 255);
    text-align: center;
    padding: 40px 16px 32px;
}
.school-foot nav {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 8px 22px;
    margin-bottom: 16px;
}
.school-foot a { color: rgb(255, 255, 255); text-decoration: none; font-size: 14px; }
.school-foot p { margin: 0 0 8px; color: rgb(255, 255, 255); }
</style>
@endsection

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">

    </div>

    <footer class="school-foot">
        <nav aria-label="Footer">
            <a href="{{ site_url() }}#mw@module-layouts-1--1">ABOUT</a>
            <a href="{{ site_url() }}#mw@module-layouts-1--4">FEATURES</a>
            <a href="{{ site_url() }}#mw@module-layouts-1--7">DIRECTIONS</a>
            <a href="{{ site_url() }}#mw@module-layouts-1--11">TEACHERS</a>
            <a href="{{ site_url() }}#mw@module-layouts-1--12">FAQ</a>
        </nav>
        <p>© All Rights Reserved.</p>
        <p>Create a website with Microweber</p>
    </footer>

@endsection
