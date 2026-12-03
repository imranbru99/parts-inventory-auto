@extends('layouts.app')
@section('title', 'Groveloft')
@section('meta_description', 'Open Groveloft when the garage in Hanoi needs Parts Inventory Auto handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Hanoi · Automotive</p>
<h1>Parts Inventory Auto</h1>
<p>Open Groveloft when the garage in Hanoi needs Parts Inventory Auto handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Groveloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Groveloft keeps</h2>
<p class="lede">These six books are the operating record for Parts Inventory Auto. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Parts Inventory Auto</h3><p>SKU, Bin, Unit cost, Odometer</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Parts Inventory Auto</h3><p>Account, Contact, Due, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Groveloft</h3><p>Payer, Tax, Money state, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Hanoi</h3><p>Role title, Hours this week, Station, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Parts Inventory Auto</h3><p>Item, Supplier contact, Minimum order, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Groveloft</h3><p>Owner, Location, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Groveloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@parts-inventory-auto.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@parts-inventory-auto.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
