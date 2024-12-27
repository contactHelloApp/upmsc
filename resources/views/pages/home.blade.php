@extends('layouts.app')

@section('content')
    @include('sections.hero')
    <hr class="red-divider">
    @include('sections.presentation')
    @include('sections.certification')
    @include('sections.gallery')
@endsection
