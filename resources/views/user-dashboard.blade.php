<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=h3, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>User DAshboard</h3>
    @if(Auth::check())

    <p> Name:{{auth()->user()->name}}</p>
    <p>Email:{{auth()->user()->email}}</p>
    @endif
    
    <form action="{{route('logout')}}" method="post">
        @csrf
        <button type="submit">LOG OUT</button>
    </form>
</body>
</html>