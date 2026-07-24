@extends('layouts.website')

@section('title', 'About Us')

@section('content')

@include('about.hero')
@include('about.story')
@include('about.mission')
@include('about.future')
@include('about.cta')

@endsection