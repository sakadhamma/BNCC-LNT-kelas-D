@extends('layout.master')

@section('title', 'Collection Page')

@section('content')
@include('component.navbar')
    <section class="row gap-5 row-cols-auto justify-content-center">
        @include('component.card')
        @include('component.card')
        @include('component.card')
        @include('component.card')
        @include('component.card')
        @include('component.card')
    </section>

@endsection