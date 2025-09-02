<!DOCTYPE html>
<html>

<head>
    <title>Student CRUD</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="container">
        <h2>Student Form</h2>
        <form method="POST" action="/student-form">
            @csrf
            <label>Name:</label>
            <input type="text" name="name" required>

            <label>ID:</label>
            <input type="text" name="student_id" required>

            <label>DOB:</label>
            <input type="date" name="dob" required>

            <label>Branch:</label>
            <input type="text" name="branch" required>

            <h3>Subjects</h3>
            <label>Math:</label>
            <input type="number" name="math" min="0" max="100">

            <label>Physics:</label>
            <input type="number" name="physics" min="0" max="100">

            <label>Chemistry:</label>
            <input type="number" name="chemistry" min="0" max="100">

            <button type="submit">Add Student</button>
        </form>

        <h3>Existing Students</h3>
        <table>
            <tr>
                <th>Name</th>
                <th>ID</th>
                <th>DOB</th>
                <th>Branch</th>
                <th>Math</th>
                <th>Physics</th>
                <th>Chemistry</th>
                <th>Actions</th>
            </tr>
            @foreach($students as $student)
            <tr>
                <td>{{ $student->name }}</td>
                <td>{{ $student->student_id }}</td>
                <td>{{ $student->dob }}</td>
                <td>{{ $student->branch }}</td>
                <td>{{ $student->math ?? '-' }}</td>
                <td>{{ $student->physics ?? '-' }}</td>
                <td>{{ $student->chemistry ?? '-' }}</td>
                <td class="actions">
                    <a href="/student-form/edit/{{ $student->id }}">Edit</a> |
                    <a href="/student-form/delete/{{ $student->id }}" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</body>

</html>