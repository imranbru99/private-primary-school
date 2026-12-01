@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Meridian offers Selective Admissions Tour, Private K-5 Enrollment, Classical Literacy Track, Parent Progress Conference, Extended Day Program, Friday Enrichment Electives across Greenwich, Stamford, Darien, New Canaan & Fairfield County.</p>
        <div class="grid-3">
            @foreach([
                ['selective-admissions','Selective Admissions Tour','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['private-k5-enrollment','Private K-5 Enrollment','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['classical-literacy','Classical Literacy Track','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['progress-conference','Parent Progress Conference','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['extended-day','Extended Day Program','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['enrichment-friday','Friday Enrichment Electives','https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80'],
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
