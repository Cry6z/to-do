<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'To-Do List')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: white;
            font-family: 'Poppins', sans-serif;
        }
        .card-custom {
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            background: white;
            max-width: 700px;   
            margin: auto;       
            min-height: 400px;  
        }
        .btn-rounded {
            border-radius: 50px;
            padding: 8px 20px;
        }
        .task-done {
            text-decoration: line-through;
            color: gray;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="card card-custom p-4">
            <h1 class="text-center mb-4">@yield('title', 'To-Do List')</h1>
            @yield('content')
        </div>
    </div>
</body>
</html>
