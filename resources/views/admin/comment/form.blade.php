@php
    $comment = $comment ?? null;
    $isEdit = $comment !== null;
@endphp
<form action="{{ $action }}" method="POST" data-disable-on-submit>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif
    <div class="form-group">
        <label for="blog_id">Post <span class="text-danger">*</span></label>
        <select name="blog_id" id="blog_id" class="form-control @error('blog_id') is-invalid @enderror" required>
            <option value="">— Selecciona —</option>
            @foreach ($blogs as $blog)
                <option value="{{ $blog->id }}" {{ (string) old('blog_id', $comment?->blog_id) === (string) $blog->id ? 'selected' : '' }}>
                    {{ $blog->name }}
                </option>
            @endforeach
        </select>
        @error('blog_id')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label for="name">Nombre <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name" maxlength="100"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $comment?->name) }}" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label for="email">Correo electrónico <span class="text-danger">*</span></label>
        <input type="email" name="email" id="email" maxlength="100"
            class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email', $comment?->email) }}" required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label for="comment">Comentario <span class="text-danger">*</span></label>
        <textarea name="comment" id="comment" rows="6" maxlength="2000"
            class="form-control @error('comment') is-invalid @enderror" required>{{ old('comment', $comment?->comment) }}</textarea>
        @error('comment')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label for="status_id">Estado <span class="text-danger">*</span></label>
        <select name="status_id" id="status_id" class="form-control @error('status_id') is-invalid @enderror" required>
            <option value="">— Selecciona —</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->id }}" {{ (string) old('status_id', $comment?->status_id) === (string) $status->id ? 'selected' : '' }}>
                    {{ $status->name }}
                </option>
            @endforeach
        </select>
        @error('status_id')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Actualizar' : 'Guardar' }}</button>
</form>
@include('admin.partials.disable-on-submit')
