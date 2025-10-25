<div class="container my-4" style="max-width: 700px;">
    <div class="card shadow-sm">
        <div class="card-body">
            <form wire:submit.prevent="save">
                <!-- Job Title -->
                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">
                        Job Title *
                    </label>
                    <input
                        type="text"
                        id="title"
                        wire:model="title"
                        class="form-control @error('title') is-invalid @enderror"
                        placeholder="Enter job title"
                    >
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Company -->
                <div class="mb-3">
                    <label for="company" class="form-label fw-semibold">
                        Company *
                    </label>
                    <input
                        type="text"
                        id="company"
                        wire:model="company"
                        class="form-control @error('company') is-invalid @enderror"
                        placeholder="Enter company name"
                    >
                    @error('company')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Location -->
                <div class="mb-3">
                    <label for="location" class="form-label fw-semibold">
                        Location *
                    </label>
                    <input
                        type="text"
                        id="location"
                        wire:model="location"
                        class="form-control @error('location') is-invalid @enderror"
                        placeholder="Enter job location"
                    >
                    @error('location')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-end pt-3">
                    <button
                        type="button"
                        class="btn btn-outline-secondary me-2"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="btn btn-primary"
                    >
                        <span wire:loading.remove>Create Job</span>
                        <span wire:loading>Creating...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
