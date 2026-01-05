@extends('layouts.sidebar')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        body { display: block; height: auto; }
        .report-form-container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .report-form-header { margin-bottom: 24px; padding-bottom: 16px; border-bottom: 2px solid #C4932F; }
        .blog-preview { background: #fffdf5; border: 2px solid #C4932F; border-radius: 12px; padding: 16px; margin-bottom: 24px; }
        .blog-preview h3 { margin: 0 0 8px 0; color: #333; }
        .blog-preview p { font-size: 0.9rem; color: #666; margin: 0; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 8px; color: #333; }
        .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 2px solid #C4932F; border-radius: 8px; box-sizing: border-box; font-size: 1rem; }
        .form-group textarea { min-height: 120px; resize: vertical; font-family: inherit; }
        .form-group select { background: white; cursor: pointer; }
        .reason-option { padding: 12px; margin-bottom: 8px; border: 2px solid #ddd; border-radius: 8px; cursor: pointer; transition: all 0.2s; }
        .reason-option:hover { border-color: #C4932F; background: #fffdf5; }
        .reason-option input { margin-right: 8px; }
        .help-text { font-size: 0.85rem; color: #666; margin-top: 8px; }
        .btn-cancel { display: inline-block; padding: 12px 24px; background: #f5f5f5; color: #666; border: none; border-radius: 8px; text-decoration: none; font-weight: 600; cursor: pointer; margin-left: 12px; }
        .btn-cancel:hover { background: #e5e5e5; }
    </style>
@endpush

@section('content')
<div class="report-form-container">
    <div class="report-form-header">
        <h1>Report Blog Post</h1>
        <p style="color: #666; margin-top: 8px;">Help us keep the community safe by reporting inappropriate content.</p>
    </div>

    <div class="blog-preview">
        <h3>{{ $post->title }}</h3>
        <p>By {{ $post->author->userName }} · Posted {{ $post->created_at->diffForHumans() }}</p>
        <p style="margin-top: 8px;">{{ Str::limit(strip_tags($post->content), 150) }}</p>
    </div>

    @if(session('error'))
        <div class="alert-banner" style="background: #fff4f4; color: #b42318; border-color: #f0b3ae; margin-bottom: 16px;">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('blog.report.store', $post->id) }}">
        @csrf

        <div class="form-group">
            <label for="reason">Reason for Report *</label>
            <select name="reason" id="reason" required onchange="updateHelpText()">
                <option value="">Select a reason...</option>
                <option value="inappropriate_content">Inappropriate Content</option>
                <option value="spam">Spam</option>
                <option value="misinformation">Misinformation</option>
                <option value="harassment">Harassment</option>
                <option value="copyright_violation">Copyright Violation</option>
                <option value="other">Other</option>
            </select>
            <p class="help-text" id="help-text">Select a reason to see more information.</p>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" placeholder="Please provide more details about why you're reporting this content..."></textarea>
            <p class="help-text">Include any additional context that would help us review this report.</p>
        </div>

        <div style="display: flex; align-items: center;">
            <button type="submit" class="auth-btn">Submit Report</button>
            <a href="{{ route('community.blog') }}" class="btn-cancel">Cancel</a>
        </div>
    </form>
</div>

<script>
const helpTexts = {
    'inappropriate_content': 'Content that is not suitable for a general audience, including offensive language, adult content, or violence.',
    'spam': 'Unsolicited or repetitive content, promotions, or links to malicious websites.',
    'misinformation': 'False or misleading information that could harm others.',
    'harassment': 'Content that targets, bullies, or threatens individuals or groups.',
    'copyright_violation': 'Content that infringes on copyrights or intellectual property rights.',
    'other': 'Any other issue not covered by the above categories.'
};

function updateHelpText() {
    const select = document.getElementById('reason');
    const helpText = document.getElementById('help-text');
    const selectedValue = select.value;

    if (selectedValue && helpTexts[selectedValue]) {
        helpText.textContent = helpTexts[selectedValue];
    } else {
        helpText.textContent = 'Select a reason to see more information.';
    }
}
</script>
@endsection
