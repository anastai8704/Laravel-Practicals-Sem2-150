@extends('layout')

@section('title', 'Students')

@section('content')
<h3>Student List</h3>

@foreach($students as $student)
    <p>{{ $student['name'] }} - {{ $student['email'] }}</p>
@endforeach
@endsection
