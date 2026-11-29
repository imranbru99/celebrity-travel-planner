@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenreed provides intake briefs, security-match desks, appearance itinerary stacks, wardrobe packet routing, secure lodging logistics, and travel-week support across Los Angeles celebrity corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','https://images.unsplash.com/photo-1542744171-b091642fac0d?auto=format&fit=crop&w=1600&q=80'],
                ['security-match-desk','Security Match Desk','https://images.unsplash.com/photo-1542744173-8e2bd5376914?auto=format&fit=crop&w=1600&q=80'],
                ['appearance-itinerary','Appearance Itinerary','https://images.unsplash.com/photo-1551836026-d5cc7bd012ea?auto=format&fit=crop&w=1600&q=80'],
                ['wardrobe-packet','Wardrobe Packet','https://images.unsplash.com/photo-1544126592-80774272354e?auto=format&fit=crop&w=1600&q=80'],
                ['secure-lodging','Secure Lodging','https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1600&q=80'],
                ['travel-week-support','Travel-Week Support','https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
