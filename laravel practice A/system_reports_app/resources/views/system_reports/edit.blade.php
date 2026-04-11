<!DOCTYPE html>
<html>
<head>
    <title>Edit Report</title>
</head>
<body>
<h2>Edit Report</h2>

<form method="POST" action="{{ route('reports.update', $report->id) }}">
    @csrf
    @method('PUT')

    Report Type: <input type="text" name="report_type" value="{{ $report->report_type }}"><br><br>
    Created By: <input type="text" name="created_by" value="{{ $report->created_by }}"><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>
