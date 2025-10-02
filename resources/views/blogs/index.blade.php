<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog List</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Blog List</h1>
            <a href="{{ route('blogs.create') }}" class="btn btn-small">+ Create New Blog</a>
        </div>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="blog-grid">
            @foreach($blogs as $blog)
                <div class="blog-card">
                    @if($blog->image)
                        <img src="{{ asset('uploads/' . $blog->image) }}" alt="Blog Image" class="blog-image">
                    @else
                        <div class="no-image">No Image</div>
                    @endif
                    
                    <div class="blog-content">
                        <div class="blog-id">#{{ $blog->id }}</div>
                        <h3 class="blog-title">{{ $blog->title }}</h3>
                        <p class="blog-text">{{ $blog->content }}</p>
                        
                        <div class="blog-actions">
                            <a href="{{ route('blogs.edit', $blog->id) }}" class="btn-edit">Edit</a>
                            <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this blog?')">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>