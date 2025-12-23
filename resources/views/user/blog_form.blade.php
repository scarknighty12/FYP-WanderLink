@extends('layouts.sidebar')

@section('content')

<h2 class="welcome-title">Create Blog Post</h2>

<div class="blog-create-card">

    <div class="blog-create-grid">

        <!-- Upload Image Box -->
        <label class="upload-box">
            <span>Upload image</span>
            <input type="file" hidden>
        </label>

        <div class="blog-create-fields">
            <label><strong>Blog Title</strong></label>
            <input type="text" class="blog-input" placeholder="Add a title...">

            <label><strong>Blog Content</strong></label>
            <textarea class="blog-textarea" placeholder="What's on your mind?"></textarea>
        </div>

    </div>

    <button class="upload-post-btn">Upload Post</button>

</div>

@endsection
