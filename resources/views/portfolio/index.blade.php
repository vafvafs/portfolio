@extends('layouts.portfolio')

@section('content')
    @include('portfolio.sections.hero')
    @include('portfolio.sections.stats')
    @include('portfolio.sections.marquee')
    @include('portfolio.sections.about')
    @include('portfolio.sections.services')
    @include('portfolio.sections.skills')
    @include('portfolio.sections.projects')
    @include('portfolio.sections.experience')
    @include('portfolio.sections.testimonials')
    @include('portfolio.sections.contact')
@endsection
