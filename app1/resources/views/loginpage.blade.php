<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
    <center>
        <form action="processlogin" method="post">
            @csrf
            <input type="text" name="email" id="" placeholder="Enter emil"><br>
            <input type="text" name="password" id="" placeholder="Enter password"><br>
            <input type="submit" value="Click me">
        </form>
    </center>
</body>
</html>