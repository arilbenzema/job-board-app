<div class="container px-3 px-sm-4 px-lg-5 my-4">
    <div class="d-flex flex-column gap-3">
        @forelse($jobs as $job)
            <div class="card border-0 shadow-sm p-4">
                <div class="row align-items-start">
                    <!-- Job Info -->
                    <div class="col-md-10">
                        <!-- Title -->
                        <h3 class="h5 fw-semibold text-dark mb-2">
                            {{ $job->title }}
                        </h3>

                        <!-- Company -->
                        <div class="d-flex align-items-center mb-2 text-secondary">
                            <i class="bi bi-building me-2"></i>
                            <span class="fw-medium">{{ $job->company }}</span>
                        </div>

                        <!-- Location -->
                        <div class="d-flex align-items-center mb-3 text-secondary">
                            <i class="bi bi-geo-alt me-2"></i>
                            <span>{{ $job->location }}</span>
                        </div>

                        <!-- Posted -->
                        <div class="d-flex align-items-center text-muted small">
                            <i class="bi bi-clock me-1"></i>
                            Posted recently
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="col-md-2 text-end d-flex align-items-start justify-content-end gap-2">
                        <!-- Edit -->
                        <button
                            type="button"
                            wire:click="editJob({{ $job->id }})"
                            class="btn btn-outline-primary btn-sm"
                            title="Edit job">
                            <i class="bi bi-pencil-square"></i>
                        </button>

                        <!-- Delete -->
                        <button
                            type="button"
                            wire:click="deleteJob({{ $job->id }})"
                            onclick="return confirm('Are you sure you want to delete this job listing?')"
                            class="btn btn-outline-danger btn-sm"
                            title="Delete job">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <!-- Empty State -->
            <div class="card border-0 shadow-sm p-5 text-center">
                <i class="bi bi-briefcase fs-1 text-secondary mb-3"></i>
                <h3 class="h6 fw-semibold text-dark mb-2">No jobs found</h3>
                <p class="text-muted mb-0">There are no job listings available at the moment.</p>
            </div>
        @endforelse
    </div>
</div>
