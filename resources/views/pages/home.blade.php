@extends('layouts.app')

@section('title', 'Vinylridge Vehicle Wraps')
@section('meta_description', 'Fleet wraps, color-change vinyl, and commercial lettering for LA brands — designers who mock panels first and installers who photograph every seam.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Vinylridge<br>Vehicle Wraps</h1>
        <p>Fleet wraps, color-change vinyl, and commercial lettering for LA brands — designers who mock panels first and installers who photograph every seam.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a wrap consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See wrap & vinyl services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Vinylridge designs and installs commercial fleet wraps, full color-change vinyl, partial wraps, commercial lettering, paint-protection accents, and wrap removal across Los Angeles.</p>
        <div class="grid-3">
            @foreach([
                ['fleet-wrap','Fleet Wrap','Consistent templates across vans and trucks.','https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1600&q=80'],
                ['color-change-vinyl','Color-Change Vinyl','Full-body color without paint.','https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80'],
                ['commercial-lettering','Commercial Lettering','Readable curb-distance graphics.','https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why LA fleets choose Vinylridge</h2>
        <p class="lede">Wrap shops who treat surface prep and panel proofs as the brand — not a rush install over dirty paint.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Panel proofs first</h3>
                <p>We mock doors and hoods before print so logos land where cameras see them.</p>
            </div>
            <div class="panel">
                <h3>Prep that lasts</h3>
                <p>Clay, wipe, and edge seals keep vinyl from lifting in coastal sun.</p>
            </div>
            <div class="panel">
                <h3>ERP-run jobs</h3>
                <p>Designs, vinyl stock, install days, and invoices stay in one stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Vinylridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> Active wraps</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>42</strong> Vinyl rolls</div>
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
