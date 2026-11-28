@extends('layouts.app')

@section('title', 'Ambercomb Meadery')
@section('meta_description', 'Olympia mead from hive talk to bottle — flights, education pours, and wholesale cases on one South Sound stack.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ambercomb<br>Meadery</h1>
        <p>Olympia mead from hive talk to bottle — flights, education pours, and wholesale cases on one South Sound stack.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a tasting</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore mead services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ambercomb offers tasting flights, hive education talks, private tastings, wholesale cases, mead-making workshops, and bottle club pickups across the South Sound.</p>
        <div class="grid-3">
            @foreach([
                ['mead-flight','Mead Flight','Traditional and melomel pours with notes.','https://images.unsplash.com/photo-1587049352846-4a222e784d38?auto=format&fit=crop&w=1600&q=80'],
                ['hive-education-talk','Hive Education Talk','Honey lots and fermentation basics.','https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-case-order','Wholesale Case Order','Retailer cases with ship windows.','https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why South Sound chooses Ambercomb</h2>
        <p class="lede">A meadery that explains honey sources and ship dates — not just pretty bottles.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Hive-to-bottle clarity</h3>
                <p>Guests hear how honey lots map to batches.</p>
            </div>
            <div class="panel">
                <h3>Flights with real notes</h3>
                <p>Traditional, melomel, and session pours stay labeled.</p>
            </div>
            <div class="panel">
                <h3>Wholesale without chase emails</h3>
                <p>Case allocations and invoices stay on one job.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ambercomb ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Open visits</div>
                    <div class="metric"><strong>$86k</strong> Pipeline</div>
                    <div class="metric"><strong>52</strong> Cases ready</div>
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
