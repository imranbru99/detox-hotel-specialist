@extends('layouts.app')

@section('title', 'Leafwake Detox Hotels')
@section('meta_description', 'Sedona detox hotels with cleanse boards, quiet-room windows, and kitchen holds on one chart - not a juice flyer that loses the next reset suite.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Leafwake<br>Detox Hotels</h1>
        <p>Sedona detox hotels with cleanse boards, quiet-room windows, and kitchen holds on one chart - not a juice flyer that loses the next reset suite.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Match a detox hotel</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse detox services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Leafwake provides intake briefs, cleanse-match desks, detox itinerary stacks, quiet lodging logistics, reset packet routing, and stay-week support across Sedona detox hotel corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','Hotels and cleanses first.','https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80'],
                ['cleanse-match-desk','Cleanse Match Desk','Cleanse notes before deposits.','https://images.unsplash.com/photo-1470071459601-9b1fc9afed56?auto=format&fit=crop&w=1600&q=80'],
                ['detox-itinerary','Detox Itinerary','Days through last checkout close.','https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Sedona travelers choose Leafwake</h2>
        <p class="lede">A detox hotel desk that treats intake briefs, cleanse desks, and quiet lodging as one continuum guests can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Cleanse boards that stick</h3>
                <p>Quiet-room notes and kitchen windows live with the stay.</p>
            </div>
            <div class="panel">
                <h3>Quiet windows that do not drift</h3>
                <p>Travel holds sit beside hotel maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run detox ops</h3>
                <p>Stays, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Leafwake ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>19</strong> Detox stays in pipeline</div>
                    <div class="metric"><strong>$720k</strong> Booking pipeline</div>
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
