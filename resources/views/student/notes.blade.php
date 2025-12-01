@extends('layouts.student')

@section('content')
<div class="page-title">📊 Mes notes</div>

<div class="card">
    <h3>Notes du trimestre</h3>

    <table class="table">
        <thead>
            <tr>
                <th>Matière</th>
                <th>Note</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Mathématiques</td><td>15/20</td></tr>
            <tr><td>Physique</td><td>14/20</td></tr>
            <tr><td>Français</td><td>12/20</td></tr>
            <tr><td>Informatique</td><td>18/20</td></tr>
        </tbody>
    </table>
</div>
@endsection
