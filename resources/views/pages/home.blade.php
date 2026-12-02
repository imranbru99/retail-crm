@extends('layouts.app')
@section('title', 'Goldenlane')
@section('meta_description', 'Goldenlane\'s Retail CRM is the retail record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Warsaw · Retail</p>
<h1>Retail CRM</h1>
<p>Goldenlane\'s Retail CRM is the retail record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Goldenlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Goldenlane keeps</h2>
<p class="lede">These six books are the operating record for Retail CRM. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail CRM</h3><p>Counter, SKU, Aisle, Shelf price</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail CRM</h3><p>Shopper, Loyalty code, Visits, Preferred aisle</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Goldenlane</h3><p>Money record, Payer, Net, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Warsaw</h3><p>Person, Role title, Hired, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail CRM</h3><p>Supplier, Item, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Goldenlane</h3><p>Entry, Time, Owner, Location</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Goldenlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-crm.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-crm.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
