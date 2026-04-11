<!DOCTYPE html>
<html>
<head>
    <title>Upload Student</title>
</head>
<body>
<h2>Upload Student Data</h2>

@if ($errors->any())
    <div style="color:red;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="POST" action="/upload" enctype="multipart/form-data">
    @csrf
    Name: <input type="text" name="name"><br><br>
    Email: <input type="email" name="email"><br><br>
    Profile Image: <input type="file" name="profile_image"><br><br>
    Document: <input type="file" name="document"><br><br>
    <button type="submit">Upload</button>
</form>

</body>
</html>