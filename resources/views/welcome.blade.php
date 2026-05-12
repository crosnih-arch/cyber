<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <h1>My Portfolio</h1>

    @foreach($portfolio as $item)

        <div style="margin-bottom:40px;">

            <img src="{{ asset('storage/' . $item->image) }}" width="300">

            <h2>{{ $item->title }}</h2>

            <p>{{ $item->description }}</p>

        </div>

    @endforeach

</body>
</html>