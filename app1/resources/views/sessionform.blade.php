<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
</head>
<body>
    <center>
        <h1>Login/Logout Page</h1>

        {{-- Always show report if it exists --}}
        @if(Session('report'))
          <p style="color:red;">{{ Session('report') }}</p>
        @endif

        @if(Session::has('user'))
            @php 
                $userData = Session::get('user');
            @endphp
            <p style="color:green;">{{ $userData->name }} Logged in...</p> 

            {{-- Logout button --}}
            <form action="{{ url('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @else
            {{-- Login form --}}
            <form action="processession" method="POST">
                @csrf
                <input type="text" name="email" placeholder="Enter email">
                <br><br>
                <input type="password" name="password" placeholder="Enter password">
                <br><br>
                <input type="submit" value="Login">
            </form>
        @endif
    </center>
</body>
</html>
