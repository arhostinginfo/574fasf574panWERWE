@extends('website.layout.header')

@section('content')
    <div class="gp-banner">
        <div class="page-container">
            <p><a href="{{ url($gpname) }}"><i class="gp-i icon-house" aria-hidden="true"></i> मुखपृष्ठ</a> › {{ $title }}</p>
            <h1>{{ $title }} <small>({{ $items->total() }})</small></h1>
        </div>
    </div>
    <div class="page-container gp-inner">
        <section class="card-section gp-plain">
            @if ($items->total() === 0)
                <p class="text-muted text-center py-5 mb-0">सध्या कोणतीही माहिती उपलब्ध नाही.</p>
            @else
                <div class="row" id="itemsGrid">
                    @include('website.partials.officer-cards')
                </div>
                @include('website.partials.load-more')
            @endif
        </section>
    </div>

@endsection
