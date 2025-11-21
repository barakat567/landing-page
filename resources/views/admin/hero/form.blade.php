<form action="{{ isset($hero) ? route('heroes.update', $hero->id) : route('heroes.store') }}" 
      method="POST" enctype="multipart/form-data">

    @csrf
    @if(isset($hero))
        @method('PUT')
    @endif


    {{-- Title --}}
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control"
               value="{{ old('title', $hero->title ?? '') }}">
    </div>

    {{-- Title Color --}}
    <div class="mb-3">
        <label>Title Color</label>
        <input type="color" name="title_color" class="form-control"
               value="{{ old('title_color', $hero->title_color ?? '#000000') }}">
    </div>

    {{-- Title HTML --}}
    <div class="mb-3">
        <label>Title HTML</label>
        <input type="text" name="titleHtml" class="form-control"
               value="{{ old('titleHtml', $hero->titleHtml ?? '') }}">
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ old('description', $hero->description ?? '') }}</textarea>
    </div>

    {{-- Badge --}}
    <div class="mb-3">
        <label>Badge</label>
        <input type="text" name="badge" class="form-control"
               value="{{ old('badge', $hero->badge ?? '') }}">
    </div>

    {{-- Metrics --}}
    <div class="mb-3">
        <label>Metrics (JSON)</label>
        <textarea name="metrics" class="form-control">{{ old('metrics', json_encode($hero->metrics ?? '')) }}</textarea>
    </div>

    {{-- Scroll Label --}}
    <div class="mb-3">
        <label>Scroll Label</label>
        <input type="text" name="scrollLabel" class="form-control"
               value="{{ old('scrollLabel', $hero->scrollLabel ?? '') }}">
    </div>

    {{-- CTA Text --}}
    <div class="mb-3">
        <label>CTA Text</label>
        <input type="text" name="cta_text" class="form-control"
               value="{{ old('cta_text', $hero->cta_text ?? '') }}">
    </div>

    {{-- CTA Link --}}
    <div class="mb-3">
        <label>CTA Link</label>
        <input type="text" name="cta_link" class="form-control"
               value="{{ old('cta_link', $hero->cta_link ?? '') }}">
    </div>

    {{-- Currency fields --}}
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

    {{-- IMAGE --}}
    <div class="mb-3">
        <label>Hero Image</label><br>

        @if(isset($hero) && $hero->getFirstMediaUrl('image'))
            <img src="{{ $hero->getFirstMediaUrl('image') }}" width="150" class="mb-2"><br>
        @endif

        <input type="file" name="image" class="form-control">
    </div>

    {{-- BACKGROUND --}}
    <div class="mb-3">
        <label>Background Image</label><br>

        @if(isset($hero) && $hero->getFirstMediaUrl('background'))
            <img src="{{ $hero->getFirstMediaUrl('background') }}" width="150" class="mb-2"><br>
        @endif
        
        <input type="file" name="background_image" class="form-control">
    </div>

    {{-- VIDEO --}}
    <div class="mb-3">
        <label>Video (File)</label><br>

        @if(isset($hero) && $hero->getFirstMediaUrl('video'))
            <video width="200" controls>
                <source src="{{ $hero->getFirstMediaUrl('video') }}">
            </video><br>
        @endif

        <input type="file" name="video_file" class="form-control">
    </div>

    {{-- VIDEO URL --}}
    <div class="mb-3">
        <label>Video URL</label>
        <input type="text" name="video_url" class="form-control"
               value="{{ old('video_url', $hero->video ?? '') }}">
    </div>

    <button class="btn btn-primary" type="submit">Save</button>

</form>
