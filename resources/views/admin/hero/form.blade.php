<div class="mb-3">
    <label>Title</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $hero->title ?? '') }}">
</div>
<div class="mb-3">
    <label>Title Color</label>
    <input type="color" name="title_color" class="form-control" value="{{ old('title_color', $hero->title_color ?? '#000000') }}">
</div>
<div class="mb-3">
    <label>Title HTML</label>
    <input type="text" name="titleHtml" class="form-control" value="{{ old('titleHtml', $hero->titleHtml ?? '') }}">
</div>
<div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control">{{ old('description', $hero->description ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label>Badge</label>
    <input type="text" name="badge" class="form-control" value="{{ old('badge', $hero->badge ?? '') }}">
</div>
<div class="mb-3">
    <label>Metrics (JSON)</label>
    <textarea name="metrics" class="form-control">{{ old('metrics', $hero->metrics ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label>Scroll Label</label>
    <input type="text" name="scrollLabel" class="form-control" value="{{ old('scrollLabel', $hero->scrollLabel ?? '') }}">
</div>
<div class="mb-3">
    <label>CTA Text</label>
    <input type="text" name="cta_text" class="form-control" value="{{ old('cta_text', $hero->cta_text ?? '') }}">
</div>
<div class="mb-3">
    <label>CTA Link</label>
    <input type="text" name="cta_link" class="form-control" value="{{ old('cta_link', $hero->cta_link ?? '') }}">
</div>
<div class="mb-3">
    <label>Currency 1</label>
    <input type="text" name="currency1" class="form-control" value="{{ old('currency1', $hero->currency1 ?? '') }}">
</div>
<div class="mb-3">
    <label>Currency 2</label>
    <input type="text" name="currency2" class="form-control" value="{{ old('currency2', $hero->currency2 ?? '') }}">
</div>
<div class="mb-3">
    <label>Currency 3</label>
    <input type="text" name="currency3" class="form-control" value="{{ old('currency3', $hero->currency3 ?? '') }}">
</div>
<div class="mb-3">
    <label>Image</label><br>
    @if(isset($hero) && $hero->image)
        <img src="{{ asset('storage/'.$hero->image) }}" width="120" class="mb-2"><br>
    @endif
    <input type="file" name="image" class="form-control">
</div>
<div class="mb-3">
    <label>Background Image</label><br>
    @if(isset($hero) && $hero->background_image)
        <img src="{{ asset('storage/'.$hero->background_image) }}" width="120" class="mb-2"><br>
    @endif
    <input type="file" name="background_image" class="form-control">
</div>
<div class="mb-3">
    <label>Video URL</label>
    <input type="text" name="video" class="form-control" value="{{ old('video', $hero->video ?? '') }}" placeholder="https://example.com/video.mp4">
</div>
