<!DOCTYPE html>
<html>

<head>
    <title>Students</title>
</head>

<body>

<h1>Student Management System</h1>

<a href="/students/create">Add New Student</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Address</th>
</tr>

@foreach($students as $student)

<tr>

<td>{{ $student->id }}</td>

<td>{{ $student->name }}</td>

<td>{{ $student->email }}</td>

<td>{{ $student->phone }}</td>

<td>{{ $student->address }}</td>

</tr>

@endforeach

</table>

</body>

</html>