{{-- @extends('errors::minimal')

@section('title', __('Page Expired'))
@section('code', '419')
@section('message', __('Page Expired')) --}}

@extends('layouts.master')


@section('title', 'NoPDF - 401 Error')

@section('content')
    <section class="container mx-auto px-4 py-12 text-center height-show">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">419 | Page Expired</h1>
    </section>
@endsection
