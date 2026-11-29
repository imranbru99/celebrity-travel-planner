@extends('layouts.app')

@section('title', 'Lumenreed Celebrity Desk')
@section('meta_description', 'Los Angeles celebrity travel with appearance boards, security windows, and lodging holds on one chart - not a fan-site itinerary that loses the next red-carpet slot.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lumenreed<br>Celebrity Desk</h1>
        <p>Los Angeles celebrity travel with appearance boards, security windows, and lodging holds on one chart - not a fan-site itinerary that loses the next red-carpet slot.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan celebrity travel</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse desk services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenreed provides intake briefs, security-match desks, appearance itinerary stacks, wardrobe packet routing, secure lodging logistics, and travel-week support across Los Angeles celebrity corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','Appearances and entourage first.','https://images.unsplash.com/photo-1542744171-b091642fac0d?auto=format&fit=crop&w=1600&q=80'],
                ['security-match-desk','Security Match Desk','Protocol notes before tickets.','https://images.unsplash.com/photo-1542744173-8e2bd5376914?auto=format&fit=crop&w=1600&q=80'],
                ['appearance-itinerary','Appearance Itinerary','Days through last red-carpet close.','https://images.unsplash.com/photo-1551836026-d5cc7bd012ea?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why LA talent chooses Lumenreed</h2>
        <p class="lede">A celebrity travel desk that treats intake briefs, security desks, and appearance logistics as one continuum managers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Appearance boards that stick</h3>
                <p>Security notes and carpet windows live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Security windows that do not drift</h3>
                <p>Travel holds sit beside arrival maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run celebrity travel ops</h3>
                <p>Trips, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lumenreed ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Desks in pipeline</div>
                    <div class="metric"><strong>$1.8M</strong> Booking pipeline</div>
                    <div class="metric"><strong>12</strong> Open intake slots</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
