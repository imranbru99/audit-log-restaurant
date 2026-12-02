@extends('layouts.app')
@section('title', 'Orcharddesk')
@section('meta_description', 'Open Orcharddesk when the kitchen in Karachi needs Audit Log Restaurant handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Karachi · Restaurant</p>
<h1>Audit Log Restaurant</h1>
<p>Open Orcharddesk when the kitchen in Karachi needs Audit Log Restaurant handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Orcharddesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Orcharddesk keeps</h2>
<p class="lede">These six books are the operating record for Audit Log Restaurant. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Audit Log Restaurant</h3><p>Ticket, Table, Course, Bill</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Audit Log Restaurant</h3><p>Guest, Favourite dish, Usual covers, Account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Orcharddesk</h3><p>Money record, Tax, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Karachi</h3><p>Person, Hours this week, Active, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Audit Log Restaurant</h3><p>Supplier, Preferred, Supplier contact, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Orcharddesk</h3><p>Owner, Location, Severity, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Orcharddesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@audit-log-restaurant.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@audit-log-restaurant.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
