@extends('layouts.app')

@section('title', 'Stitchwright Atelier')
@section('meta_description', 'LA costume design and production with sketches, patterns, builds, and aging — fabric, fittings, and set deliveries tracked so call sheets stay on wardrobe.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Stitchwright<br>Atelier</h1>
        <p>LA costume design and production with sketches, patterns, builds, and aging — fabric, fittings, and set deliveries tracked so call sheets stay on wardrobe.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a design consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See production services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Stitchwright Atelier delivers costume design, pattern making, custom builds, aging and distress, continuity fittings, and set delivery coordination across Greater Los Angeles.</p>
        <div class="grid-3">
            @foreach([
                ['costume-design','Costume Design','Boards that become builds.','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['custom-builds','Custom Builds','Hero pieces on deadline.','https://images.unsplash.com/photo-1594938298603-c8148c4dae35?auto=format&fit=crop&w=1600&q=80'],
                ['set-delivery','Set Delivery','Labeled packs to call.','https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why LA productions call Stitchwright</h2>
        <p class="lede">An atelier that treats design boards, builds, and truck packs as one production job — not three Slack threads.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Design with build notes</h3>
                <p>Sketches carry fabric SKUs and aging steps into the same job card.</p>
            </div>
            <div class="panel">
                <h3>Fitting cadence on calendar</h3>
                <p>Actor fittings deplete notions and lock alteration windows.</p>
            </div>
            <div class="panel">
                <h3>Set-ready ERP</h3>
                <p>Invoices, fabric inventory, and delivery appointments live in Filament.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Stitchwright ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Active builds</div>
                    <div class="metric"><strong>$310k</strong> Prod pipeline</div>
                    <div class="metric"><strong>9</strong> Fittings today</div>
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
