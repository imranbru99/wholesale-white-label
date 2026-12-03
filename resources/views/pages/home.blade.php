@extends('layouts.app')
@section('title', 'Amberdock')
@section('meta_description', 'Open Amberdock when the warehouse in Lagos needs Wholesale White Label handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lagos · Wholesale</p>
<h1>Wholesale White Label</h1>
<p>Open Amberdock when the warehouse in Lagos needs Wholesale White Label handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Amberdock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Amberdock keeps</h2>
<p class="lede">These six books are the operating record for Wholesale White Label. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale White Label</h3><p>Order number, Account, Channel, Handler</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale White Label</h3><p>Account, Contact, Channel, Approved</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Amberdock</h3><p>Reference, Chase on, Money note, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lagos</h3><p>Station, Review, Crew note, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale White Label</h3><p>Tax number, Pack quantity, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Amberdock</h3><p>Owner, Location, Closed, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Amberdock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@wholesale-white-label.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@wholesale-white-label.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
