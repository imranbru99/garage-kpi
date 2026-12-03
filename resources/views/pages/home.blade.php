@extends('layouts.app')
@section('title', 'Yarrowloft')
@section('meta_description', 'Dublin is where Yarrowloft put Garage KPI. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dublin · Automotive</p>
<h1>Garage KPI</h1>
<p>Dublin is where Yarrowloft put Garage KPI. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Yarrowloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Yarrowloft keeps</h2>
<p class="lede">These six books are the operating record for Garage KPI. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Garage KPI</h3><p>Job card, Plate, Due, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Garage KPI</h3><p>Account, Contact, Due, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Yarrowloft</h3><p>Payer, Reference, Chase on, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Phone, Station, Skill, Emergency contact</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Garage KPI</h3><p>Supplier SKU, Pack quantity, Lead days, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Yarrowloft</h3><p>Owner, What happened, Severity, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Yarrowloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@garage-kpi.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@garage-kpi.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
