@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Vinylridge designs and installs commercial fleet wraps, full color-change vinyl, partial wraps, commercial lettering, paint-protection accents, and wrap removal across Los Angeles.</p>
        <div class="grid-3">
            @foreach([
                ['fleet-wrap','Fleet Wrap','https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1600&q=80'],
                ['color-change-vinyl','Color-Change Vinyl','https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80'],
                ['partial-wrap','Partial Wrap','https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1600&q=80'],
                ['commercial-lettering','Commercial Lettering','https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1600&q=80'],
                ['ppf-accents','PPF Accents','https://images.unsplash.com/photo-1511919884226-fd3cad34687c?auto=format&fit=crop&w=1600&q=80'],
                ['wrap-removal','Wrap Removal','https://images.unsplash.com/photo-1506521781263-d8422e82f08e?auto=format&fit=crop&w=1600&q=80'],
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
