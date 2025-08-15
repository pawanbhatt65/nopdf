{{-- @extends('errors::minimal')

@section('title', __('Forbidden'))
@section('code', '403')
@section('message', __($exception->getMessage() ?: 'Forbidden')) --}}

@extends('layouts.master')


@section('title', 'NoPDF - 401 Error')

@section('content')
    <section class="container mx-auto px-4 py-12 text-center height-show">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">403 | Forbidden</h1>
    </section>
@endsection
