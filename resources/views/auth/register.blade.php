<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registation</title>
</head>
<body>
    <h1>Registation Page</h1>
    <form method="Post" action="{{route('register')}}">
        @csrf
        <div>
            <label for="name">Name</label>
            <input type="text" name="name" id="name" required />
        </div>
        <div>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required />
        </div>
         <div>
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required />
        </div>
         <div>
            <label for="password_confirmation">Confirm Password</label>
            <input type="password_confirmation" name="password_confirmation" id="password_confirmation" required />
        </div>
        <div>
            <button type="submit">Register</button>
        </div>
    </form>
</body>
</html>
