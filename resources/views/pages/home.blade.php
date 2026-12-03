@extends('layouts.app')
@section('title', 'Timberandco')
@section('meta_description', 'In Istanbul, Timberandco runs Exam Manager as the daily book of the campus, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Istanbul · Education</p>
<h1>Exam Manager</h1>
<p>In Istanbul, Timberandco runs Exam Manager as the daily book of the campus, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Timberandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Timberandco keeps</h2>
<p class="lede">These six books are the operating record for Exam Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Exam Manager</h3><p>Learner code, Course, Fee balance, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Exam Manager</h3><p>Learner, Guardian, Attendance, Enrolled</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Timberandco</h3><p>Currency, Late fee, Approved, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Istanbul</h3><p>Station, Review, Overtime ok, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Exam Manager</h3><p>Tax number, Pack quantity, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Timberandco</h3><p>Owner, Location, What happened, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Timberandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@exam-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@exam-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
