<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>

<h2>Student List</h2>

@foreach($students as $student)
    <div style="border:1px solid black; padding:10px; margin-bottom:10px;">
        <p>Name: {{ $student->name }}</p>
        <p>Email: {{ $student->email }}</p>
        <img src="{{ asset('storage/'.$student->profile_image) }}" width="120">
        <br>
        <a href="{{ asset('storage/'.$student->document) }}" target="_blank">View Document</a>
    </div>
@endforeach

</body>
</html>