<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Create Post</h1>

<form method="POST" action="{{ route('posts.store')}}">
    @csrf
    <input type="text" name="title" placeholder= "Title"><br><br>
    <textarea name="content" placeholder="Content"></textarea><br></br>
    <button type="submit">Save</button>
</form>
</body>
</html>