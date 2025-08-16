<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
    <center>
        <h1>Login Form</h1>
        <form action="processlogin" method="post">
            @csrf
            <input type="text" name="name" id="" placeholder="Enter Name"><br>
            <input type="text" name="email" id="" placeholder="Enter Email"><br>
            <input type="submit" value="Click me">
        </form>

        <br>

        @if (Session('msg'))
            {{Session('msg')}}
        @endif


        @if(isset($records))
            <table border="1">
                <tr style="background-color: antiquewhite; color:blue; ">
                    <td>Name</td>
                    <td>Email</td>
                </tr>
            @foreach($records as $item)
                    <tr>
                        <td>{{$item->name}}</td>
                        <td>{{$item->email}}</td>
                    </tr>
            @endforeach
            </table>
        @endif


    </center>
</body>
</html>