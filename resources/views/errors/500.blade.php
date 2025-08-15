{{-- @extends('errors::minimal')

@section('title', __('Server Error'))
@section('code', '500')
@section('message', __('Server Error')) --}}

@extends('layouts.master')


@section('title', 'NoPDF - 401 Error')

@section('content')
    <section class="container mx-auto px-4 py-12 text-center height-show">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">500 | Server Error</h1>
    </section>
@endsection
