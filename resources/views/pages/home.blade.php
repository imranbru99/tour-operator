@extends('layouts.app')

@section('title', 'Ridgewoven Tours')
@section('meta_description', 'Asheville guided tours with guest manifests, weather holds, and ERP-tracked vans — so every departure has a clear roster and route note.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ridgewoven<br>Tours</h1>
        <p>Asheville guided tours with guest manifests, weather holds, and ERP-tracked vans — so every departure has a clear roster and route note.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a guided tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See tour packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ridgewoven runs day tours, multi-day packages, private charters, brewery loops, waterfall hikes, and guest logistics across the Asheville Blue Ridge corridor.</p>
        <div class="grid-3">
            @foreach([
                ['day-tour','Day Tour','Overlooks with locked manifests.','https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80'],
                ['private-charter','Private Charter','Custom vans for groups.','https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&w=1600&q=80'],
                ['waterfall-hike','Waterfall Hike','Guided trails with gear lists.','https://images.unsplash.com/photo-1452421822248-d4c2b47f0c81?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Blue Ridge guests choose Ridgewoven</h2>
        <p class="lede">A tour desk that treats manifests, guide briefings, and weather holds as one ops system — not a whiteboard at dawn.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Manifests that match vans</h3>
                <p>Guest lists and seat counts lock before departure.</p>
            </div>
            <div class="panel">
                <h3>Weather holds with notes</h3>
                <p>We document alternate routes when fog closes overlooks.</p>
            </div>
            <div class="panel">
                <h3>ERP-run departures</h3>
                <p>Packages, gear kits, and invoices share one tour job.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ridgewoven ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>19</strong> Tours week</div>
                    <div class="metric"><strong>$64k</strong> Pipeline</div>
                    <div class="metric"><strong>6</strong> Guides live</div>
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
