<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet">
</head>
<body>
    <script src="public/js/bootsrap.bundle.min.js"></script>
    <nav>

        <a href="{{ route('categories') }}">Categories</a>
        <a href="{{ route('authors') }}">Authors</a>
        <a href="{{ route('books') }}">Books</a>
    </nav>
</body>
</html>
