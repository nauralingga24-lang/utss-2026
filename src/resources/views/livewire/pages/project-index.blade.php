<div>
    <section class="page-hero">
        <div class="container">
            <span class="badge">Showcase</span>

            <h1>Daftar Project</h1>

            <p>
                Halaman ini menampilkan daftar project yang pernah atau sedang dibuat.
                Data project dikelola secara dinamis melalui admin panel Filament.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="project-grid">
                @forelse ($projects as $project)
                    <article class="project-card">
                        @if ($project->thumbnail_path)
                            <img
                                src="{{ asset('storage/' . $project->thumbnail_path) }}"
                                alt="{{ $project->title }}"
                                class="project-image"
                            >
                        @else
                            <div class="project-image-placeholder">
                                Project
                            </div>
                        @endif

                        <div class="project-body">
                            <span class="project-category">
                                {{ $project->category }}
                            </span>

                            <h3>{{ $project->title }}</h3>

                            <p>{{ $project->excerpt }}</p>

                            <div class="tech-list">
                                @foreach ($project->tech_stack ?? [] as $tech)
                                    <span>{{ $tech }}</span>
                                @endforeach
                            </div>

                            <div class="project-progress">
                                <div class="project-progress-info">
                                    <span>Status: {{ str_replace('_', ' ', ucfirst($project->status)) }}</span>
                                    <span>{{ $project->progress_percentage }}%</span>
                                </div>

                                <div class="progress">
                                    <div
                                        class="progress-bar"
                                        style="width: {{ $project->progress_percentage }}%"
                                    ></div>
                                </div>
                            </div>

                            <a
                                href="{{ route('projects.show', $project->slug) }}"
                                class="card-link"
                            >
                                Detail Project
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        Belum ada data project.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</div>