@extends('layouts.app')

@section('title', 'Psalteroom')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Christianity</p>
        <h1>Psalteroom</h1>
        <p>Psalteroom orders songs for one service, the musical key, and the moment in the liturgy where each song belongs.</p>
        <p>Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Playlist</a></div>
        <ul><li><strong>Song</strong> — recorded on each playlist row.</li><li><strong>Service</strong> — recorded on each playlist row.</li><li><strong>Key</strong> — recorded on each playlist row.</li><li><strong>Moment</strong> — recorded on each playlist row.</li><li><strong>Order</strong> — recorded on each playlist row.</li><li><strong>Rehearsed</strong> — recorded on each playlist row.</li><li><strong>Chart note</strong> — recorded on each playlist row.</li></ul>
    </div>
</section>
@endsection
