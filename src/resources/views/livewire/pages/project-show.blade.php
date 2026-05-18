<div>
    <section class="page-hero">
        <div class="container">
            <span class="badge">{{ $project->category }}</span>

            <h1>{{ $project->title }}</h1>

            <p>{{ $project->excerpt }}</p>
        </div>
    </section>

    <section class="section">
        <div class="container detail-grid">
            <article class="detail-content">
                @if ($project->thumbnail_path)
                    <img
                        src="{{ asset('storage/' . $project->thumbnail_path) }}"
                        alt="{{ $project->title }}"
                        class="detail-image"
                    >
                @endif

                <div class="detail-card">
                    <h2>Deskripsi Project</h2>

                    <p>
                        {!! nl2br(e($project->description)) !!}
                    </p>
                </div>

                <div class="detail-card">
                    <h2>Tech Stack</h2>

                    <div class="tech-list large">
                        @forelse ($project->tech_stack ?? [] as $tech)
                            <span>{{ $tech }}</span>
                        @empty
                            <span>Belum ada tech stack.</span>
                        @endforelse
                    </div>
                </div>
            </article>

            <aside class="detail-sidebar">
                <div class="sidebar-card">
                    <h3>Status Progress</h3>

                    <div class="status-box">
                        <span>Status</span>
                        <strong>{{ str_replace('_', ' ', ucfirst($project->status)) }}</strong>
                    </div>

                    <div class="status-box">
                        <span>Progress</span>
                        <strong>{{ $project->progress_percentage }}%</strong>
                    </div>

                    <div class="progress">
                        <div
                            class="progress-bar"
                            style="width: {{ $project->progress_percentage }}%"
                        ></div>
                    </div>
                </div>

                <div class="sidebar-card">
                    <h3>Link Project</h3>

                    @if ($project->repository_url)
                        <a
                            href="{{ $project->repository_url }}"
                            target="_blank"
                            class="btn btn-outline full"
                        >
                            Repository
                        </a>
                    @endif

                    @if ($project->demo_url)
                        <a
                            href="{{ $project->demo_url }}"
                            target="_blank"
                            class="btn btn-primary full"
                        >
                            Live Demo
                        </a>
                    @endif

                    @if (! $project->repository_url && ! $project->demo_url)
                        <p class="muted">
                            Link project belum tersedia.
                        </p>
                    @endif
                </div>
            </aside>
        </div>
    </section>
</div>