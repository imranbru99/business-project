@extends('layouts.app')
@section('title', 'Business Project')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Juniperpoint in Paris: For local business in Paris, Juniperpoint uses Business Project instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Project</h3><p>Job code, Client, Job state, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Project</h3><p>Account, Phone, City, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Juniperpoint</h3><p>Money record, Payer, Issued, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Person, Role title, Shift, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Project</h3><p>Supplier, Item, Pack quantity, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Juniperpoint</h3><p>Entry, Happened, Location, Follow up</p></div></a></div>
</div></section>
@endsection
