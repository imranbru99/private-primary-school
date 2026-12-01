@extends('layouts.app')

@section('title', 'Meridian Private Primary')
@section('meta_description', 'Meridian connects Selective Admissions Tour, Private K-5 Enrollment, Classical Literacy Track, Parent Progress Conference, and Extended Day Program on one ERP — so transcripts, placements, and teacher notes stop living in separate silos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Meridian<br>Primary</h1>
        <p>Meridian connects Selective Admissions Tour, Private K-5 Enrollment, Classical Literacy Track, Parent Progress Conference, and Extended Day Program on one ERP — so transcripts, placements, and teacher notes stop living in separate silos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a selective admissions tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore private primary programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Meridian offers Selective Admissions Tour, Private K-5 Enrollment, Classical Literacy Track, Parent Progress Conference, Extended Day Program, Friday Enrichment Electives across Greenwich, Stamford, Darien, New Canaan & Fairfield County.</p>
        <div class="grid-3">
            @foreach([
                ['selective-admissions','Selective Admissions Tour','Enrollment teams can audit progress.','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['private-k5-enrollment','Private K-5 Enrollment','Enrollment teams can audit progress.','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['classical-literacy','Classical Literacy Track','Enrollment teams can audit progress.','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Greenwich, Stamford, Darien, New Canaan families choose Meridian</h2>
        <p class="lede">A private primary school that treats admissions, homeroom placement, and parent updates as one enrollment — not scattered email threads.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Enrollment with visible milestones</h3>
                <p>Application checklists and document queues post to the guardian portal before homeroom review.</p>
            </div>
            <div class="panel">
                <h3>Programs tied to literacy maps</h3>
                <p>Teachers share the same progress map the front office uses for conferences.</p>
            </div>
            <div class="panel">
                <h3>ERP-ready family services</h3>
                <p>Extended day, supplies, and specialty desk notes reference one pupil timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Meridian ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>212</strong> Enrolled pupils</div>
                    <div class="metric"><strong>$318k</strong> Tuition pipeline</div>
                    <div class="metric"><strong>16</strong> Class seats open</div>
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
