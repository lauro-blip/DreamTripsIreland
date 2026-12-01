{{-- All tours, filterable by category and destination (server-rendered; filters are plain links/forms). --}}
@extends('layouts.site', ['seo' => $seo, 'bodyClass' => 'page-tours'])

@section('content')
    <section class="ithx-hero"><h1>{{ $activeCategory ? $activeCategory->name.' Tours' : 'Ireland Tours & Vacation Packages' }}</h1></section>
    <section class="tours sec-pad-x">
        <div class="wrap-wide">
            <form method="GET" action="{{ u('/all-tours') }}" class="tours__filters" aria-label="Filter tours">
                <div class="tours__chips" role="list">
                    <a role="listitem" href="{{ u('/all-tours') }}{{ $activeDestination ? '?destination='.$activeDestination->slug : '' }}" class="tours__chip {{ ! $activeCategory ? 'is-active' : '' }}">All tours</a>
                    @foreach ($categories as $cat)
                        <a role="listitem" href="{{ u('/all-tours') }}?category={{ $cat->slug }}{{ $activeDestination ? '&destination='.$activeDestination->slug : '' }}"
                           class="tours__chip {{ $activeCategory?->id === $cat->id ? 'is-active' : '' }}" @if ($activeCategory?->id === $cat->id) aria-current="true" @endif>{{ $cat->name }}</a>
                        @foreach ($cat->children as $child)
                            <a role="listitem" href="{{ u('/all-tours') }}?category={{ $child->slug }}" class="tours__chip tours__chip--sub {{ $activeCategory?->id === $child->id ? 'is-active' : '' }}">{{ $child->name }}</a>
                        @endforeach
                    @endforeach
                </div>
                @if ($activeCategory)<input type="hidden" name="category" value="{{ $activeCategory->slug }}">@endif
                <label class="tours__dest">
                    <span>Destination</span>
                    <select name="destination" onchange="this.form.submit()">
                        <option value="">All destinations</option>
                        @foreach ($destinations as $d)
                            <option value="{{ $d->slug }}" @selected($activeDestination?->id === $d->id)>{{ $d->name }}</option>
                        @endforeach
                    </select>
                </label>
                <noscript><button type="submit" class="btn btn-card">Filter</button></noscript>
            </form>

            <p class="tours__count" role="status">{{ $packages->count() }} {{ \Illuminate\Support\Str::plural('tour', $packages->count()) }}</p>
            @if ($packages->isEmpty())
                <p class="tours__empty">No tours match these filters yet. <a href="{{ u('/all-tours') }}">See all tours</a> or <button type="button" class="linklike" @click="$store.modal.open('quote')">ask us for a custom itinerary</button>.</p>
            @else
                <ul class="lpp__grid">
                    @foreach ($packages as $pkg)
                        <li><x-package-card :package="$pkg" /></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
@endsection
