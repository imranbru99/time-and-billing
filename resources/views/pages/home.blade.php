@extends('layouts.app')

@section('title', 'Timebill')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lagos</p>
        <h1>Timebill</h1>
        <p>Timebill turns hours into a bill: the client, the hours, the rate, and a billed flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Time and bill</a>
        </div>
        <ul><li><strong>Client</strong> — stored on each Time and Billing record.</li><li><strong>Hours</strong> — stored on each Time and Billing record.</li><li><strong>Rate</strong> — stored on each Time and Billing record.</li><li><strong>Billed</strong> — stored on each Time and Billing record.</li></ul>
    </div>
</section>
@endsection
