<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'TaskMaster')</title>

    <!-- CSS global -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>

<body class="@yield('body-class')">

    @yield('content')

</body>

</html>