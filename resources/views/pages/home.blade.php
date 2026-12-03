@extends('layouts.app')
@section('title', 'Quietgate')
@section('meta_description', 'Quietgate\'s Professional Budget is the professional services record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Madrid · Professional services</p>
<h1>Professional Budget</h1>
<p>Quietgate\'s Professional Budget is the professional services record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quietgate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quietgate keeps</h2>
<p class="lede">These six books are the operating record for Professional Budget. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional Budget</h3><p>Budget name, Period, Variance, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional Budget</h3><p>Account, Contact, Reference, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quietgate</h3><p>Money record, Tax, Money state, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Madrid</h3><p>Person, Hours this week, Station, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional Budget</h3><p>Supplier, Supplier contact, Minimum order, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quietgate</h3><p>Owner, Follow up, Witness, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quietgate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-budget.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-budget.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
