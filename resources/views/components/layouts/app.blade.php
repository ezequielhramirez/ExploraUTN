@extends('layouts.app')

@section('title', $title ?? 'Dashboard')

@section('content')
    {{ $slot }}
@endsection
