<!DOCTYPE html>
<html lang="en">
<head>
    <title>{{ $title ?? 'Laravel App' }}</title>
</head>
<body>

    <nav>
        <a href="/">Home</a> |
        <a href="/about">About</a>
    </nav>

    <hr>

    {{ $slot }}

</body>
</html>
