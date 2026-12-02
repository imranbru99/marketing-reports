@extends('layouts.app')

@section('title', 'Marketreport')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Osaka</p>
        <h1>Marketreport</h1>
        <p>Marketreport saves a period, the headline, and the decision it supports.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Reports</a>
        </div>
        <ul><li><strong>Period</strong> — stored on each Marketing Reports record.</li><li><strong>Headline</strong> — stored on each Marketing Reports record.</li><li><strong>Decision</strong> — stored on each Marketing Reports record.</li><li><strong>Shared</strong> — stored on each Marketing Reports record.</li></ul>
    </div>
</section>
@endsection
