<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit Post</h1>

<form method="POST" action="{{route('posts.update', $post) }}">
    @csrf
    @method('Put')

    <input type="text" name="title" value="{{$post->title }}"><br></br>
    <textarea name="content">{{ $post->content}}</textarea><br></br>

    <button type="submit">Update</button>
</form>
</body>
</html>