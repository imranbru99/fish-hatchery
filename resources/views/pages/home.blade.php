@extends('layouts.app')

@section('title', 'Rillwater Hatchery')
@section('meta_description', 'Trout and salmon fingerlings for Idaho ranch ponds and restoration partners — broodstock, raceways, and delivery loads tracked from egg take to stocking invoice.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Rillwater<br>Hatchery</h1>
        <p>Trout and salmon fingerlings for Idaho ranch ponds and restoration partners — broodstock, raceways, and delivery loads tracked from egg take to stocking invoice.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a stocking quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View hatchery services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Rillwater produces trout and salmon fingerlings, runs pond stocking deliveries, broodstock consulting, water-quality checks, and custom grow-out contracts across southern Idaho.</p>
        <div class="grid-3">
            @foreach([
                ['trout-fingerlings','Trout Fingerlings','Lot-coded rainbow and cutthroat for ranch ponds.','https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80'],
                ['pond-stocking','Pond Stocking','Oxygenated delivery with release notes.','https://images.unsplash.com/photo-1535591273668-578e31182c4f?auto=format&fit=crop&w=1600&q=80'],
                ['water-quality-check','Water Quality Check','DO and temp checks before you stock.','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why ponds book Rillwater</h2>
        <p class="lede">Magic Valley hatchery crews who treat water quality, lot codes, and delivery timing as one system — not last-minute tank chaos.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Lot-tracked fry</h3>
                <p>Egg takes and raceway lots stay coded so buyers know what they receive.</p>
            </div>
            <div class="panel">
                <h3>Pond-ready delivery</h3>
                <p>Oxygenated hauls with density notes matched to your water and season.</p>
            </div>
            <div class="panel">
                <h3>ERP-run hatchery</h3>
                <p>Orders, feed inventory, and stocking appointments live on one ops record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Rillwater ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Open orders</div>
                    <div class="metric"><strong>$156k</strong> Pipeline</div>
                    <div class="metric"><strong>64</strong> Raceway lots</div>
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
