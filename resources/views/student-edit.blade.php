<!DOCTYPE html>
<html>

<head>
    <title>Edit Student</title>
</head>

<body>
    <h2>Edit Student</h2>
    <form method="POST" action="/student-form/edit/{{ $student->id }}">
        @csrf
        <label>Name:</label>
        <input type="text" name="name" value="{{ $student->name }}" required>

        <label>ID:</label>
        <input type="text" name="student_id" value="{{ $student->student_id }}" required>

        <label>DOB:</label>
        <input type="date" name="dob" value="{{ $student->dob }}" required>

        <label>Branch:</label>
        <input type="text" name="branch" value="{{ $student->branch }}" required>

        <h3>Subjects</h3>
        <label>Math:</label>
        <input type="number" name="math" value="{{ $student->math }}" min="0" max="100">

        <label>Physics:</label>
        <input type="number" name="physics" value="{{ $student->physics }}" min="0" max="100">

        <label>Chemistry:</label>
        <input type="number" name="chemistry" value="{{ $student->chemistry }}" min="0" max="100">

        <button type="submit">Update</button>
    </form>
    <a href="/student-form">Back to list</a>
</body>

</html>