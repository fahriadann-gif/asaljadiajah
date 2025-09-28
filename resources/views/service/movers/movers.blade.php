@extends('home.layouts.home-layout-wrapper')

@section('content')
    {{-- Hero section --}}
    @include('service.movers.layouts.movers-hero')

    {{-- Description section --}}
    @include('service.movers.layouts.movers-desc')

    {{-- Features section --}}
    @include('service.movers.layouts.movers-feature')

    
@endsection
