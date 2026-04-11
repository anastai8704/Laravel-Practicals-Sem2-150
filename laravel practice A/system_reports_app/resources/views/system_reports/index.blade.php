<!DOCTYPE html>
<html>
<head>
    <title>System Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>System Reports</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('reports.create') }}" class="btn btn-primary mb-2">Add Report</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Report Type</th>
        <th>Created By</th>
        <th>Action</th>
    </tr>

    @foreach($reports as $report)
    <tr>
        <td>{{ $report->id }}</td>
        <td>{{ $report->report_type }}</td>
        <td>{{ $report->created_by }}</td>
        <td>
            <!-- Edit Button -->
            <a href="{{ route('reports.edit', $report->id) }}" class="btn btn-sm btn-warning">
                Edit
            </a>

            <!-- Delete Button -->
            <form action="{{ route('reports.destroy', $report->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger"
                    onclick="return confirm('Are you sure you want to delete this record?')">
                    Delete
                </button>
            </form>
        </td>
    </tr>
    @endforeach
    
</table>

</body>
</html>
