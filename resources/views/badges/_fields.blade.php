<div class="row g-3">
    <div class="col-12">
        <label for="name" class="form-label">Nom</label>
        <input type="text" name="name" id="name" class="form-control" maxlength="50" required value="{{ old('name', $badge?->name) }}">
    </div>
    <div class="col-6">
        <label for="icon" class="form-label">Icône (emoji)</label>
        <input type="text" name="icon" id="icon" class="form-control" maxlength="8" required value="{{ old('icon', $badge?->icon ?? '⭐') }}">
    </div>
    <div class="col-6">
        <label for="color" class="form-label">Couleur</label>
        <input type="color" name="color" id="color" class="form-control form-control-color w-100" value="{{ old('color', $badge?->color ?? '#0d6efd') }}">
    </div>
</div>
