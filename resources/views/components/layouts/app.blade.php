@extends('layouts.dashboard')

@section('title', $title ?? 'Dashboard')

@section('content')
    {{ $slot }}
@endsection
