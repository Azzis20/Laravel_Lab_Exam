<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie-edge">
    <title>Update Blog</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container form-container">
        <h2>Update Blog</h2>
        <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" value="{{ $blog->title }}" name="title" required>
            </div>
            
            <div class="form-group">
                <label for="content">Content</label>
                <textarea id="content" name="content" required>{{ $blog->content }}</textarea>
            </div>
            
            <div class="form-group">
                <label for="image">Image</label>
                @if($blog->image)
                    <div class="current-image">
                        <div class="image-label">Current image:</div>
                        <img src="{{ asset('uploads/' . $blog->image) }}" alt="Blog image">
                    </div>
                @endif
                <input type="file" id="image" name="image">
            </div>
            
            <button type="submit" class="btn">Update Blog</button>
            <a href="{{ route('blogs.index') }}" class="back-link">← Back to list</a>
        </form>
    </div>
</body>
</html>