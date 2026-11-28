@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ambercomb offers tasting flights, hive education talks, private tastings, wholesale cases, mead-making workshops, and bottle club pickups across the South Sound.</p>
        <div class="grid-3">
            @foreach([
                ['mead-flight','Mead Flight','https://images.unsplash.com/photo-1587049352846-4a222e784d38?auto=format&fit=crop&w=1600&q=80'],
                ['hive-education-talk','Hive Education Talk','https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?auto=format&fit=crop&w=1600&q=80'],
                ['private-tasting','Private Tasting','https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-case-order','Wholesale Case Order','https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?auto=format&fit=crop&w=1600&q=80'],
                ['mead-making-workshop','Mead-Making Workshop','https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=1600&q=80'],
                ['bottle-club-pickup','Bottle Club Pickup','https://images.unsplash.com/photo-1551024709-8f23befc0f44?auto=format&fit=crop&w=1600&q=80'],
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
