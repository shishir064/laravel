<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <ul>
        @foreach ($names as $nam)
        <li><a href="/name/{{$nam['id']}}">{{$nam['nam']}}</a></li>
          
        @endforeach
    </ul>
</body>
</html>