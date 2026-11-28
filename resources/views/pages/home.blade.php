@extends('layouts.app')

@section('title', 'Northlane Talent')
@section('meta_description', 'Chicago recruiting for tech, ops, and professional searches — scorecards, pipelines, and offer notes tracked so hiring managers see progress, not black-box updates.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Northlane<br>Talent</h1>
        <p>Chicago recruiting for tech, ops, and professional searches — scorecards, pipelines, and offer notes tracked so hiring managers see progress, not black-box updates.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a search intake</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse recruiting services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Northlane Talent runs contingent search, retained search, RPO pods, executive search, interview coaching, and offer negotiation support across Chicago and remote Midwest roles.</p>
        <div class="grid-3">
            @foreach([
                ['contingent-search','Contingent Search','Weekly pipeline with scorecards.','https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=1600&q=80'],
                ['retained-search','Retained Search','Exclusive research and milestone billing.','https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1600&q=80'],
                ['rpo-pod','RPO Pod','Embedded capacity for burst hiring.','https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Chicago teams hire with Northlane</h2>
        <p class="lede">Recruiters who write scorecards before sourcing — and keep every stage on one engagement record.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Scorecard-first intake</h3>
                <p>We define must-haves before outreach so interviews stay fair.</p>
            </div>
            <div class="panel">
                <h3>Pipeline you can see</h3>
                <p>Stage counts and notes live on the search card for hiring managers.</p>
            </div>
            <div class="panel">
                <h3>ERP-run placements</h3>
                <p>Retainers, contingencies, and invoices share one client timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Northlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open searches</div>
                    <div class="metric"><strong>$410k</strong> Fee pipeline</div>
                    <div class="metric"><strong>68</strong> Candidates live</div>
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
