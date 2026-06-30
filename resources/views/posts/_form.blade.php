<div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $post->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Keywords (optional)</label>
    <input type="text" name="keywords" class="form-control" value="{{ old('keywords', '') }}" placeholder="Comma separated">
</div>

<div class="mb-3">
    <label class="form-label">Excerpt</label>
    <textarea name="excerpt" class="form-control" rows="3">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Content</label>
    <textarea name="content" class="form-control" rows="10">{{ old('content', $post->content ?? '') }}</textarea>
</div>

<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="generate_ai" id="generate_ai" value="1">
    <label class="form-check-label" for="generate_ai">Generate content with AI</label>
    <small class="form-text text-muted">When checked, AI will generate the post content from the title/keywords.</small>
</div>
