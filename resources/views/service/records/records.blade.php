@extends('home.layouts.home-layout-wrapper')

@section('content')
    {{-- Hero section --}}
    @include('service.records.layouts.records-hero')

    {{-- Description section --}}
    @include('service.records.layouts.records-desc')

    {{-- Features section --}}
    @include('service.records.layouts.records-feature')

    
@endsection
