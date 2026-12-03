@extends('layouts.app')
@section('title', 'Juniperpoint')
@section('meta_description', 'Juniperpoint in Paris: For local business in Paris, Juniperpoint uses Business Project instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Paris · Local business</p>
<h1>Business Project</h1>
<p>Juniperpoint in Paris: For local business in Paris, Juniperpoint uses Business Project instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Juniperpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Juniperpoint keeps</h2>
<p class="lede">These six books are the operating record for Business Project. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Project</h3><p>Job code, Client, Job state, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Project</h3><p>Account, Phone, City, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Juniperpoint</h3><p>Money record, Payer, Issued, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Person, Role title, Shift, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Project</h3><p>Supplier, Item, Pack quantity, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Juniperpoint</h3><p>Entry, Happened, Location, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Juniperpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-project.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-project.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
