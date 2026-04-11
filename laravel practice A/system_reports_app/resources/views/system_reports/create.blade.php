<!DOCTYPE html>
<html>
<head>
    <title>Add Report</title>
</head>
<body>
<h2>Add Report</h2>

<form method="POST" action="{{ route('reports.store') }}">
    @csrf

    Report Type: <input type="text" name="report_type"><br><br>
    Created By: <input type="text" name="created_by"><br><br>

    <button type="submit">Save</button>
</form>

</body>
</html>
