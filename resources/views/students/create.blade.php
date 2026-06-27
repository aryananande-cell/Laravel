<!DOCTYPE html>
<html>

<head>
    <title>Create Student</title>
</head>

<body>

    <h1>Create Student Account</h1>

    <form action="/students" method="POST">

        @csrf

        <label>Name</label><br>
        <input type="text" name="name"><br><br>

        <label>Email</label><br>
        <input type="email" name="email"><br><br>

        <label>Phone</label><br>
        <input type="text" name="phone"><br><br>

        <label>Address</label><br>
        <textarea name="address"></textarea><br><br>

        <button type="submit">
            Save Student
        </button>

    </form>

</body>

</html>