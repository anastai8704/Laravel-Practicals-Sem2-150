<!DOCTYPE html>
<html>
<head>
    <title>Secure Form</title>
</head>
<body>

<h2>Secure Input Form</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

@if ($errors->any())
    <div style="color:red;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="POST" action="/secure-form">
    @csrf

    Name:
    <input type="text" name="name"><br><br>

    Email:
    <input type="email" name="email"><br><br>

    <button type="submit">Submit</button>
</form>

</body>
</html>