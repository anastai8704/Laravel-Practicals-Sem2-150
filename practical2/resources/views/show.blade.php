@extends('layout')

@section('title', 'Submitted Data')

@section('content')
<h3>Submitted Data</h3>

@if($data)
    <p>Name: {{ $data['name'] }}</p>
    <p>Email: {{ $data['email'] }}</p>
@endif
@endsection
