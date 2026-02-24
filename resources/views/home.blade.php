@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1>Homepage</h1>
    <p>Welkom bij Jamin.</p>
    <p><a href="{{ route('allergenen.index') }}">Ga naar Overzicht Allergenen</a></p>
@endsection