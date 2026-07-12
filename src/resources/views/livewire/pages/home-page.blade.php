<div>
    <section class="hero-section">
        <div class="container hero-grid">
            <div class="hero-content">
                <span class="badge">Personal Portfolio</span>

                <h1>
                    Halo, saya
                    <span>{{ $profile?->name ?? 'Lingga Naura Rediana' }}</span>
                </h1>

                <h2>
                    {{ $profile?->title ?? 'Mahasiswa' }}
                </h2>

                <p>
                    {{ $profile?->short_bio ?? 'Saya Adalah Fullstack Developer' }}
                </p>

                <div class="hero-actions">
                    <a href="{{ route('projects.index') }}" class="btn btn-primary">
                        Lihat Project
                    </a>

                    <a href="{{ route('contact') }}" class="btn btn-outline">
                        Hubungi Saya
                    </a>
                </div>

                <div class="hero-socials">
                    @if ($profile?->github_url)
                        <a href="{{ $profile->github_url }}" target="_blank">
                            GitHub
                        </a>
                    @endif

                    @if ($profile?->linkedin_url)
                        <a href="{{ $profile->linkedin_url }}" target="_blank">
                            Instagram
                        </a>
                    @endif

                    @if ($profile?->website_url)
                        <a href="{{ $profile->website_url }}" target="_blank">
                            Website
                        </a>
                    @endif
                </div>
            </div>

            <div class="hero-card">
                @if ($profile?->photo_path)
                    <img
                        src="{{ asset('storage/' . $profile->photo_path) }}"
                        alt="{{ $profile->name }}"
                        class="profile-photo"
                    >
                @else
            <div class="profile-photo-sketch">
                 <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                 <circle cx="100" cy="100" r="95" fill="#ffffff"/>

              <!-- rambut -->
                     <path d="
                         M100 38
                         C65 38 45 62 45 100
                         C45 145 60 180 85 190
                         L115 190
                         C140 180 155 145 155 100
                         C155 62 135 38 100 38
                         Z
                         " fill="#111827"/>

              <!-- wajah -->
                     <ellipse cx="100" cy="105" rx="32" ry="40" fill="#f8fafc"/>

              <!-- poni -->
                     <path d="
                         M70 78
                         C80 55 120 55 130 78
                         C120 70 110 66 100 66
                         C90 66 80 70 70 78
                         Z
                         " fill="#111827"/>
                 </svg>
            </div>
        @endif

                <h3>{{ $profile?->name ?? 'Lingga Naura Rediana' }}</h3>
                <p>{{ $profile?->location ?? 'Walet' }}</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading">
                <span>About</span>
                <h2>Profil Profesional</h2>
                <p>
                    Bio singkat dan fokus keahlian yang saya gunakan dalam membangun aplikasi web.
                </p>
            </div>

            <div class="about-card">
                <p>
                    {!! nl2br(e($profile?->about ?? 'Saya Adalah Mahasiswa Semester 4')) !!}
                </p>
            </div>
        </div>
    </section>

    <section class="section section-soft">
        <div class="container">
            <div class="section-heading">
                <span>Stack</span>
                <h2>Keahlian</h2>
                <p>
                    Stack teknologi yang digunakan pada project ini.
                </p>
            </div>

            <div class="skill-grid">
                @forelse ($skills as $skill)
                    <div class="skill-card">
                        <div class="skill-header">
                            <h3>{{ $skill->name }}</h3>
                            <span>{{ $skill->level }}%</span>
                        </div>

                        <p>{{ $skill->category }}</p>

                        <div class="progress">
                            <div
                                class="progress-bar"
                                style="width: {{ $skill->level }}%"
                            ></div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        Belum ada data skill.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading">
                <span>Showcase</span>
                <h2>Project Unggulan</h2>
                <p>
                    Beberapa project yang pernah atau sedang dibuat.
                </p>
            </div>

            <div class="project-grid">
                @forelse ($featuredProjects as $project)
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
                        Belum ada project unggulan.
                    </div>
                @endforelse
            </div>

            <div class="center-action">
                <a href="{{ route('projects.index') }}" class="btn btn-primary">
                    Lihat Semua Project
                </a>
            </div>
        </div>
    </section>
</div>