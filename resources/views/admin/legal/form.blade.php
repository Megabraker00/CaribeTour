@php
    $document = $document ?? null;
    $isEdit = $document !== null;
@endphp
<form action="{{ $action }}" method="POST" data-disable-on-submit>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif
    <div class="form-group">
        <label for="name">Título <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name" maxlength="255"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $document?->name) }}" required autofocus>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label for="slug">Slug <span class="text-danger">*</span></label>
        <input type="text" name="slug" id="slug" maxlength="255"
            class="form-control @error('slug') is-invalid @enderror"
            value="{{ old('slug', $document?->slug) }}" required
            pattern="^[a-z0-9]+(?:-[a-z0-9]+)*$">
        @error('slug')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="form-text text-muted">Solo minúsculas, números y guiones. Si lo dejas vacío al guardar, se genera del título.</small>
    </div>
    <div class="form-group">
        <label for="status_id">Estado <span class="text-danger">*</span></label>
        <select name="status_id" id="status_id" class="form-control @error('status_id') is-invalid @enderror" required>
            <option value="">— Selecciona —</option>
            @foreach ($statuses as $st)
                <option value="{{ $st->id }}" {{ (string) old('status_id', $document?->status_id) === (string) $st->id ? 'selected' : '' }}>
                    {{ $st->name }}
                </option>
            @endforeach
        </select>
        @error('status_id')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label for="content">Contenido <span class="text-danger">*</span></label>
        <div class="pell-legal-content-wrapper @error('content') is-invalid @enderror">
            <div id="pell-legal-content-mount" class="pell"></div>
            <textarea name="content" id="content" class="d-none" rows="12"
                autocomplete="off">{{ old('content', $document?->content) }}</textarea>
        </div>
        @error('content')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Actualizar' : 'Guardar' }}</button>
</form>
@include('admin.partials.disable-on-submit')
<script>
    (function () {
        const nameField = document.getElementById('name');
        const slugField = document.getElementById('slug');
        if (!nameField || !slugField) {
            return;
        }
        nameField.addEventListener('blur', function () {
            if (slugField.value.trim() !== '') {
                return;
            }
            slugField.value = nameField.value
                .toLowerCase()
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        });
    })();
</script>
