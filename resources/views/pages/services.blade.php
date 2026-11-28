@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Rillwater produces trout and salmon fingerlings, runs pond stocking deliveries, broodstock consulting, water-quality checks, and custom grow-out contracts across southern Idaho.</p>
        <div class="grid-3">
            @foreach([
                ['trout-fingerlings','Trout Fingerlings','https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80'],
                ['salmon-fingerlings','Salmon Fingerlings','https://images.unsplash.com/photo-1535591273668-578e31182c4f?auto=format&fit=crop&w=1600&q=80'],
                ['pond-stocking','Pond Stocking Delivery','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80'],
                ['broodstock-consult','Broodstock Consult','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
                ['water-quality-check','Water Quality Check','https://images.unsplash.com/photo-1439066615861-d1af74d74000?auto=format&fit=crop&w=1600&q=80'],
                ['custom-grow-out','Custom Grow-Out','https://images.unsplash.com/photo-1464226184886-96c4f9d4b2f7?auto=format&fit=crop&w=1600&q=80'],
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
