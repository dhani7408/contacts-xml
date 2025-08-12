<div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text"
           name="name"
           id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $contact->name ?? '') }}"
           >
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="phone" class="form-label">Phone</label>
    <input type="text"
           name="phone"
           id="phone"
           class="form-control @error('phone') is-invalid @enderror"
           value="{{ old('phone', $contact->phone ?? '') }}"
           >
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
