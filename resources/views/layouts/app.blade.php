<!DOCTYPE html>
<html>
<head>
    <title>Book App</title>
</head>
<body>
    <h1>Book CRUD</h1>
    <hr>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @yield('content')
</body>
</html>
