@extends('layouts.student')

@section('content')
<div class="page-title">📅 Emploi du temps</div>

<div class="card">
    <h3>Semaine actuelle</h3>

    <table class="table">
        <thead>
            <tr>
                <th>Jour</th>
                <th>Cours</th>
                <th>Horaire</th>
            </tr>
        </thead>

        <tbody>
            <tr><td>Lundi</td><td>Maths</td><td>08h00 - 10h00</td></tr>
            <tr><td>Mardi</td><td>Physique</td><td>10h00 - 12h00</td></tr>
            <tr><td>Mercredi</td><td>Français</td><td>14h00 - 16h00</td></tr>
            <tr><td>Jeudi</td><td>Informatique</td><td>08h00 - 10h00</td></tr>
            <tr><td>Vendredi</td><td>Sport</td><td>09h00 - 11h00</td></tr>
        </tbody>
    </table>
</div>
@endsection
