<div>
    <section class="page-hero">
        <div class="container">
            <span class="badge">Contact</span>

            <h1>Hubungi Saya</h1>

            <p>
                Kirim pesan melalui form berikut. Pesan akan tersimpan ke database
                dan dapat dilihat melalui admin panel Filament.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container contact-grid">
            <div class="contact-info-card">
                <h2>Informasi Kontak</h2>

                <p>
                    Form ini menjadi integrasi dinamis antara frontend Livewire dan database MariaDB.
                </p>

                <div class="contact-point">
                    <strong>Framework</strong>
                    <span>Laravel</span>
                </div>

                <div class="contact-point">
                    <strong>Frontend</strong>
                    <span>Livewire + Blade</span>
                </div>

                <div class="contact-point">
                    <strong>Admin Panel</strong>
                    <span>Filament v3</span>
                </div>

                <div class="contact-point">
                    <strong>Database</strong>
                    <span>MariaDB</span>
                </div>
            </div>

            <form wire:submit.prevent="submit" class="contact-form">
                @if (session()->has('success'))
                    <div class="alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="form-group">
                    <label for="name">Nama</label>

                    <input
                        id="name"
                        type="text"
                        wire:model="name"
                        placeholder="Masukkan nama"
                    >

                    @error('name')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        id="email"
                        type="email"
                        wire:model="email"
                        placeholder="nama@email.com"
                    >

                    @error('email')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="subject">Subjek</label>

                    <input
                        id="subject"
                        type="text"
                        wire:model="subject"
                        placeholder="Subjek pesan"
                    >

                    @error('subject')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="message">Pesan</label>

                    <textarea
                        id="message"
                        rows="6"
                        wire:model="message"
                        placeholder="Tulis pesan..."
                    ></textarea>

                    @error('message')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary full">
                    <span wire:loading.remove wire:target="submit">
                        Kirim Pesan
                    </span>

                    <span wire:loading wire:target="submit">
                        Mengirim...
                    </span>
                </button>
            </form>
        </div>
    </section>
</div>