@extends('layouts.app')
@section('title', 'Quiethall')
@section('meta_description', 'Daycare Manager is the operating desk Quiethall uses in Shanghai for local business work: customers, stock, money, and the people on the desk.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Shanghai · Local business</p>
<h1>Daycare Manager</h1>
<p>Daycare Manager is the operating desk Quiethall uses in Shanghai for local business work: customers, stock, money, and the people on the desk.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quiethall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quiethall keeps</h2>
<p class="lede">These six books are the operating record for Daycare Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Daycare Manager</h3><p>Job title, Booked for, Charge, Finished</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Daycare Manager</h3><p>Account, Contact, Window start, External reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quiethall</h3><p>Reference, Late fee, Approved, Money note</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Shanghai</h3><p>Skill, Overtime ok, Badge, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Daycare Manager</h3><p>Ships from, Last cost, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quiethall</h3><p>Location, Closed, What happened, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quiethall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@daycare-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@daycare-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
