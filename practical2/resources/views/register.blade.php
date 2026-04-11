@extends('layout')

@section('title', 'Register')

@section('content')
<form method="POST" action="/register">
    @csrf

    Name:<br>
    <input type="text" name="name">
    @error('name')
        <p style="color:red">{{ $message }}</p>
    @enderror
    <br><br>

    Email:<br>
    <input type="text" name="email">
    @error('email')
        <p style="color:red">{{ $message }}</p>
    @enderror
    <br><br>

    Password:<br>
    <input type="password" name="password">
    @error('password')
        <p style="color:red">{{ $message }}</p>
    @enderror
    <br><br>

    <button type="submit">Submit</button>
</form>
@endsection
