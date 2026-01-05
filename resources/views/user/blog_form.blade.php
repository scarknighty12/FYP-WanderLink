@extends('layouts.sidebar')

@section('content')

<div class="blog-create-container">
    <div class="blog-create-header">
        <h1>Create Blog Post</h1>
        <p>Share your travel experiences with the community</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <div class="alert-icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <circle cx="10" cy="10" r="8" stroke="currentColor" stroke-width="2"/>
                    <path d="M7 7L13 13M13 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <div>
                <strong>Please fix the following errors:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('blog.store') }}" method="POST" enctype="multipart/form-data" class="blog-create-form">
        @csrf

        <!-- Image Upload -->
        <div class="image-upload-section">
            <label class="image-upload-label" for="image-upload">
                <div class="image-upload-box" id="image-preview-box">
                    <div class="upload-placeholder">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <path d="M21 15l-5-5L5 21"/>
                        </svg>
                        <span>Click to upload an image</span>
                        <span class="upload-hint">JPEG, PNG, GIF up to 2MB</span>
                    </div>
                    <img id="image-preview" src="" alt="" style="display: none;">
                </div>
                <input type="file" id="image-upload" name="image" accept="image/jpeg,image/png,image/jpg,image/gif" hidden>
                <button type="button" class="remove-image-btn" id="remove-image" style="display: none;">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                        <path d="M5 6.5A.5.5 0 0 1 5.5 6h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0 3A.5.5 0 0 1 5.5 9h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5z"/>
                    </svg>
                </button>
            </label>
        </div>

        <!-- Title Input -->
        <div class="form-group">
            <label for="title" class="form-label">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 4h16M4 12h16M4 8h10"/>
                </svg>
                Title
            </label>
            <input type="text"
                   id="title"
                   name="title"
                   class="form-input"
                   placeholder="Give your post a catchy title..."
                   value="{{ old('title') }}"
                   required
                   maxlength="255">
        </div>

        <!-- Content Textarea -->
        <div class="form-group">
            <label for="content" class="form-label">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 19l7-7 3 3-7 7-3-3z"/>
                    <path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/>
                    <path d="M2 2l7.586 7.586"/>
                    <circle cx="11" cy="11" r="2"/>
                </svg>
                Content
            </label>
            <textarea
                      id="content"
                      name="content"
                      class="form-textarea"
                      placeholder="Share your travel story, tips, or experiences..."
                      rows="8"
                      required>{{ old('content') }}</textarea>
        </div>

        <!-- Actions -->
        <div class="form-actions">
            <a href="{{ route('community.blog') }}" class="btn btn-secondary">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Cancel
            </a>
            <button type="submit" class="btn btn-primary">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                    <polyline points="17 8 12 3 7 8"/>
                    <line x1="12" y1="3" x2="12" y2="15"/>
                </svg>
                Publish Post
            </button>
        </div>

    </form>
</div>

<script>
const imageUpload = document.getElementById('image-upload');
const imagePreview = document.getElementById('image-preview');
const imagePreviewBox = document.getElementById('image-preview-box');
const removeImageBtn = document.getElementById('remove-image');

imageUpload.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            imagePreview.src = e.target.result;
            imagePreview.style.display = 'block';
            removeImageBtn.style.display = 'flex';
            imagePreviewBox.querySelector('.upload-placeholder').style.display = 'none';
        }
        reader.readAsDataURL(file);
    }
});

removeImageBtn.addEventListener('click', function() {
    imageUpload.value = '';
    imagePreview.src = '';
    imagePreview.style.display = 'none';
    removeImageBtn.style.display = 'none';
    imagePreviewBox.querySelector('.upload-placeholder').style.display = 'flex';
});
</script>

<style>
    .blog-create-container {
        max-width: 700px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    .blog-create-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .blog-create-header h1 {
        font-size: 1.875rem;
        font-weight: 700;
        color: #111827;
        margin: 0 0 0.5rem 0;
    }

    .blog-create-header p {
        color: #6b7280;
        font-size: 1rem;
        margin: 0;
    }

    .alert {
        display: flex;
        gap: 0.75rem;
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        background: #fef2f2;
        border: 1px solid #fca5a5;
    }

    .alert-icon {
        color: #dc2626;
        flex-shrink: 0;
        display: flex;
        align-items: flex-start;
    }

    .alert strong {
        display: block;
        color: #991b1b;
        margin-bottom: 0.25rem;
    }

    .alert ul {
        margin: 0.25rem 0 0 0;
        padding-left: 1.25rem;
        color: #dc2626;
    }

    .alert li {
        margin-bottom: 0.25rem;
    }

    .blog-create-form {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .image-upload-section {
        position: relative;
    }

    .image-upload-label {
        display: block;
        cursor: pointer;
    }

    .image-upload-box {
        width: 100%;
        aspect-ratio: 16 / 9;
        border: 2px dashed #d1d5db;
        border-radius: 16px;
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        overflow: hidden;
        position: relative;
    }

    .image-upload-box:hover {
        border-color: #f59e0b;
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    }

    .upload-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.75rem;
        color: #6b7280;
    }

    .upload-placeholder svg {
        color: #f59e0b;
    }

    .upload-placeholder span:first-of-type {
        font-weight: 500;
        color: #374151;
    }

    .upload-hint {
        font-size: 0.875rem;
        color: #9ca3af !important;
    }

    #image-preview {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .remove-image-btn {
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(0, 0, 0, 0.6);
        color: white;
        border: none;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .remove-image-btn:hover {
        background: rgba(0, 0, 0, 0.8);
        transform: scale(1.05);
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 600;
        color: #374151;
        font-size: 0.9375rem;
    }

    .form-label svg {
        color: #f59e0b;
    }

    .form-input,
    .form-textarea {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 1rem;
        font-family: inherit;
        transition: all 0.2s ease;
        background: #fff;
    }

    .form-input:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }

    .form-input::placeholder,
    .form-textarea::placeholder {
        color: #9ca3af;
    }

    .form-textarea {
        resize: vertical;
        min-height: 150px;
        line-height: 1.6;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        padding-top: 1rem;
        border-top: 1px solid #e5e7eb;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9375rem;
        cursor: pointer;
        border: none;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn svg {
        flex-shrink: 0;
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #4b5563;
    }

    .btn-secondary:hover {
        background: #e5e7eb;
        color: #374151;
    }

    .btn-primary {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
        box-shadow: 0 6px 16px rgba(245, 158, 11, 0.4);
        transform: translateY(-1px);
    }

    .btn-primary:active {
        transform: translateY(0);
    }
</style>

@endsection
