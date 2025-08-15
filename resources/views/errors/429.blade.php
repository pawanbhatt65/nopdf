{{-- @extends('errors::minimal')

@section('title', __('Too Many Requests'))
@section('code', '429')
@section('message', __('Too Many Requests')) --}}

@extends('layouts.master')


@section('title', 'NoPDF - 401 Error')

@section('content')
    <section class="container mx-auto px-4 py-12 text-center height-show">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">429 | Too Many Requests</h1>
    </section>
@endsection
