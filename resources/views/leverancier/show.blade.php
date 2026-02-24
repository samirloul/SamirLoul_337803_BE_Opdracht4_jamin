@extends('layouts.app')

@section('title', 'Overzicht leverancier gegevens')

@section('content')
<h1>Overzicht leverancier gegevens</h1>

@if(!$leverancier)
    <div class="alert">Geen leverancier gevonden voor dit product.</div>
@else
    <div class="box">
        <p><strong>Leverancier:</strong> {{ $leverancier->LeverancierNaam }}</p>
        <p><strong>Contactpersoon:</strong> {{ $leverancier->ContactPersoon }}</p>
        <p><strong>Mobiel:</strong> {{ $leverancier->Mobiel }}</p>

        @if($geenAdres)
            <div class="alert">Er is zijn geen adresgegevens bekent</div>
        @else
            <p><strong>Adres:</strong>
                {{ $leverancier->Straat }} {{ $leverancier->Huisnummer }},
                {{ $leverancier->Postcode }} {{ $leverancier->Stad }}
            </p>
        @endif
    </div>
@endif

<p style="margin-top: 12px;">
    <a href="{{ route('allergenen.index') }}">Terug</a>
</p>
@endsection