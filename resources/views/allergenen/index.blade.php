@extends('layouts.app')

@section('title', 'Overzicht Allergenen')

@section('content')
<h1>Overzicht Allergenen</h1>

<form method="GET" action="{{ route('allergenen.index') }}">
    <label for="allergeen_id">Allergeen:</label>
    <select name="allergeen_id" id="allergeen_id">
        <option value="0">Maak selectie</option>
        @foreach($allergenen as $a)
            <option value="{{ $a->Id }}" @selected((int)$allergeenId === (int)$a->Id)>{{ $a->Naam }}</option>
        @endforeach
    </select>
    <button type="submit">Maak selectie</button>
</form>

<table>
    <thead>
    <tr>
        <th>Product</th>
        <th>Allergeen</th>
        <th>Omschrijving</th>
        <th>Aantal aanwezig</th>
        <th>Info</th>
    </tr>
    </thead>
    <tbody>
    @forelse($rows as $row)
        <tr>
            <td>{{ $row->ProductNaam }}</td>
            <td>{{ $row->AllergeenNaam }}</td>
            <td>{{ $row->Omschrijving }}</td>
            <td>{{ $row->AantalAanwezig ?? 'NULL' }}</td>
            <td>
                <a href="{{ route('leverancier.show', ['productId' => $row->ProductId]) }}">?</a>
            </td>
        </tr>
    @empty
        <tr><td colspan="5">Geen resultaten.</td></tr>
    @endforelse
    </tbody>
</table>

<div style="margin-top: 12px;">
    {{ $rows->links() }}
</div>
@endsection