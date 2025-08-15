{{-- @extends('errors::minimal')

@section('title', __('Not Found'))
@section('code', '404')
@section('message', __('Not Found')) --}}


@extends('layouts.master')


@section('title', 'NoPDF - 401 Error')

@section('content')
    <section class="container mx-auto px-4 py-12 text-center height-show">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">404 | Not Found</h1>
    </section>
@endsection
