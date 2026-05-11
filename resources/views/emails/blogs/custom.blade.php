<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            padding: 20px;
            border: 1px solid #ddd;
        }
        .title {
            color: blue;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="title">Blog Updated</h2>

        <p><strong>Title:</strong> {{ $blog->title }}</p>

        <p><strong>Content:</strong> {{ $blog->content }}</p>

        <p><strong>Author:</strong> {{ $blog->user->name }}</p>

        <p><strong>Updated At:</strong> {{ $blog->updated_at }}</p>
    </div>
</body>
</html>