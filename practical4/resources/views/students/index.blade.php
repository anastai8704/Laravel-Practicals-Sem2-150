<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4">🎓 Student Management System</h2>

    <div class="card p-4 shadow">
        <div class="row">
            <div class="col-md-4">
                <input id="name" class="form-control mb-2" placeholder="Name">
            </div>
            <div class="col-md-4">
                <input id="email" class="form-control mb-2" placeholder="Email">
            </div>
            <div class="col-md-2">
                <input id="age" class="form-control mb-2" placeholder="Age">
            </div>
            <div class="col-md-2">
                <button onclick="addStudent()" class="btn btn-primary w-100">Add</button>
            </div>
        </div>
    </div>

    <table class="table table-bordered mt-4 bg-white">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="data"></tbody>
    </table>
</div>

<script>
const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function loadStudents(){
    fetch('/students/fetch')
        .then(res => res.json())
        .then(data => {
            let html = '';
            data.forEach(s => {
                html += `
                <tr>
                    <td>${s.id}</td>
                    <td>${s.name}</td>
                    <td>${s.email}</td>
                    <td>${s.age}</td>
                    <td>
                        <button class="btn btn-danger btn-sm" onclick="deleteStudent(${s.id})">Delete</button>
                    </td>
                </tr>`;
            });
            document.getElementById('data').innerHTML = html;
        })
        .catch(err => console.error('Load error:', err));
}

function addStudent(){
    const nameVal = document.getElementById('name').value;
    const emailVal = document.getElementById('email').value;
    const ageVal = document.getElementById('age').value;

    fetch('/students', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            name: nameVal,
            email: emailVal,
            age: ageVal
        })
    })
    .then(res => res.json())
    .then(() => {
        loadStudents();
        document.getElementById('name').value = '';
        document.getElementById('email').value = '';
        document.getElementById('age').value = '';
    })
    .catch(err => console.error('Add error:', err));
}

function deleteStudent(id){
    fetch(`/students/delete/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(() => loadStudents())
    .catch(err => console.error('Delete error:', err));
}

loadStudents();
</script>

</body>
</html>
