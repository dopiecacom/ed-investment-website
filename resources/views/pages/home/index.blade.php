@extends('layouts.app')

@section('title', 'ED Investment — Doradztwo, Inwestycje, Finanse')

@section('content')
    <main>
        @include('pages.home.hero')
        @include('pages.home.about')
        @include('pages.home.services')
        @include('pages.home.portfolio')
        @include('pages.home.timeline')
        @include('pages.home.contact')
    </main>

    <x-site-footer />
@endsection
