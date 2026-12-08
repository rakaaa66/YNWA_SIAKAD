<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Mata Kuliah | KRS Kampus</title>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #172033; background: #f4f6fb; }
        * { box-sizing: border-box; }
        body { margin: 0; }
        header { height: 72px; display: flex; align-items: center; justify-content: space-between; padding: 0 max(24px, calc((100% - 1120px) / 2)); border-bottom: 1px solid #e8ebf2; background: #fff; }
        .brand { display: flex; align-items: center; gap: 11px; font-weight: 750; letter-spacing: -.03em; }
        .brand-mark { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 12px; color: #fff; background: #4f46e5; }
        .user { display: flex; align-items: center; gap: 18px; color: #68758a; font-size: .9rem; }
        .user strong { color: #253149; }
        .logout { border: 0; padding: 8px 12px; border-radius: 9px; color: #556176; background: #f1f3f8; font: inherit; cursor: pointer; }
        main { width: min(100% - 40px, 1120px); margin: 42px auto 72px; }
        .intro { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; margin-bottom: 28px; }
        h1 { margin: 0 0 8px; font-size: clamp(1.7rem, 3vw, 2.25rem); letter-spacing: -.045em; }
        .subheading { margin: 0; color: #718096; line-height: 1.6; }
        .term-note { padding: 10px 14px; border: 1px solid #e4e8f0; border-radius: 12px; color: #556176; background: #fff; font-size: .88rem; white-space: nowrap; }
        .notice { margin-bottom: 20px; padding: 13px 16px; border-radius: 12px; color: #166534; background: #eaf8ef; }
        .alert { margin-bottom: 20px; padding: 13px 16px; border-radius: 12px; color: #a33b35; background: #fff0ef; }
        .section-heading { display: flex; align-items: center; justify-content: space-between; margin: 36px 0 16px; }
        h2 { margin: 0; font-size: 1.15rem; letter-spacing: -.02em; }
        .count { color: #7a8496; font-size: .88rem; }
        .availability-status { color: #7a8496; font-size: .78rem; }
        .section-meta { display: flex; align-items: center; gap: 14px; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .course { padding: 21px; border: 1px solid #e6eaf1; border-radius: 17px; background: #fff; box-shadow: 0 5px 16px #243a5b08; }
        .course-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
        .code { color: #737e92; font-size: .78rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
        h3 { margin: 6px 0 0; font-size: 1.08rem; line-height: 1.4; }
        .credits { padding: 6px 9px; border-radius: 9px; color: #4338ca; background: #eeedff; font-size: .78rem; font-weight: 700; white-space: nowrap; }
        .details { display: grid; grid-template-columns: 1fr 1fr; gap: 11px 16px; margin: 19px 0; color: #657187; font-size: .86rem; }
        .details strong { display: block; margin-bottom: 3px; color: #29364e; font-weight: 650; }
        .capacity { display: flex; justify-content: space-between; margin-bottom: 8px; color: #6e7a8e; font-size: .8rem; }
        .bar { height: 7px; overflow: hidden; border-radius: 99px; background: #edf0f5; }
        .bar span { display: block; height: 100%; border-radius: inherit; background: #5a55e7; }
        .bar span.full { background: #dc6262; }
        .course-footer { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 17px; }
        .seat { color: #526076; font-size: .85rem; }
        .add { border: 0; border-radius: 10px; padding: 10px 14px; color: #fff; background: #4f46e5; font: inherit; font-weight: 700; cursor: pointer; }
        .add:hover { background: #4338ca; }
        .add:disabled { color: #7e8797; background: #edf0f5; cursor: not-allowed; }
        .empty { grid-column: 1 / -1; padding: 32px; border: 1px dashed #d8deea; border-radius: 15px; color: #68758a; background: #fff; text-align: center; }
        .selected { border: 1px solid #e6eaf1; border-radius: 15px; background: #fff; overflow: hidden; }
        .selected-row { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 15px 19px; border-bottom: 1px solid #edf0f5; }
        .selected-row:last-child { border-bottom: 0; }
        .selected-name { font-weight: 650; }
        .selected-meta { margin-top: 4px; color: #788397; font-size: .84rem; }
        .status { padding: 6px 9px; border-radius: 99px; color: #946200; background: #fff4d7; font-size: .76rem; font-weight: 700; white-space: nowrap; }
        @media (max-width: 760px) { .grid { grid-template-columns: 1fr; } .intro { align-items: flex-start; flex-direction: column; } header { padding: 0 20px; } main { margin-top: 30px; } }
        @media (max-width: 520px) { .user span { display: none; } .details { grid-template-columns: 1fr 1fr; gap: 12px; } .selected-row { align-items: flex-start; } }
    </style>
</head>
<body>
    <header>
        <div class="brand"><span class="brand-mark">K</span><span>KRS Kampus</span></div>
        <div class="user">
            <span>Halo, <strong>{{ $mahasiswa->nama_lengkap }}</strong></span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout" type="submit">Keluar</button>
            </form>
        </div>
    </header>

    <main>
        <div class="intro">
            <div>
                <h1>Tambah mata kuliah</h1>
                <p class="subheading">Pilih kelas yang tersedia untuk program studi Anda. Kursi terbatas—siapa cepat, dia dapat.</p>
            </div>
            <div class="term-note">{{ $mahasiswa->nim }} &nbsp;·&nbsp; {{ $mahasiswa->programStudi->nama_prodi }}</div>
        </div>

        @if (session('status'))
            <div class="notice">{{ session('status') }}</div>
        @endif
        @if ($errors->has('id_jadwal'))
            <div class="alert">{{ $errors->first('id_jadwal') }}</div>
        @endif

        <section>
            <div class="section-heading">
                <h2>Kelas tersedia</h2>
                <div class="section-meta">
                    <span class="count">{{ $jadwals->count() }} kelas</span>
                    <span class="availability-status" id="availability-status" role="status" aria-live="polite">Memperbarui kursi...</span>
                </div>
            </div>
            <div class="grid">
                @forelse ($jadwals as $jadwal)
                    @php
                        $kapasitas = $jadwal->ruangKela->kapasitas;
                        $terisi = $jadwal->k_r_s_count;
                        $sisa = max(0, $kapasitas - $terisi);
                        $penuh = $sisa === 0;
                        $persentase = $kapasitas > 0 ? min(100, ($terisi / $kapasitas) * 100) : 100;
                    @endphp
                    <article class="course">
                        <div class="course-top">
                            <div>
                                <div class="code">{{ $jadwal->mataKuliah->kode_mk }} · {{ $jadwal->tahun_akademik }} · {{ $jadwal->semester_tipe }}</div>
                                <h3>{{ $jadwal->mataKuliah->nama_mk }}</h3>
                            </div>
                            <span class="credits">{{ $jadwal->mataKuliah->sks }} SKS</span>
                        </div>
                        <div class="details">
                            <div><strong>Jadwal</strong>{{ $jadwal->hari }}, {{ $jadwal->jam_mulai->format('H:i') }}–{{ $jadwal->jam_selesai->format('H:i') }}</div>
                            <div><strong>Ruang</strong>{{ $jadwal->ruangKela->nama_ruang }}</div>
                            <div><strong>Dosen</strong>{{ $jadwal->dosen->nama_lengkap }}</div>
                            <div><strong>Kapasitas</strong>{{ $kapasitas }} mahasiswa</div>
                        </div>
                        <div class="capacity">
                            <span>Kursi terisi</span>
                            <span data-enrolled-count="{{ $jadwal->id_jadwal }}">{{ $terisi }} / {{ $kapasitas }}</span>
                        </div>
                        <div class="bar"><span data-seat-progress="{{ $jadwal->id_jadwal }}" class="{{ $penuh ? 'full' : '' }}" style="width: {{ $persentase }}%"></span></div>
                        <div class="course-footer">
                            <span class="seat" data-seat-remaining="{{ $jadwal->id_jadwal }}">{{ $penuh ? 'Kelas penuh' : $sisa . ' kursi tersisa' }}</span>
                            @if (in_array($jadwal->id_jadwal, $jadwalTerdaftar))
                                <button class="add" data-course-button="{{ $jadwal->id_jadwal }}" data-enrolled="true" type="button" disabled>Sudah ditambahkan</button>
                            @else
                                <form method="POST" action="{{ route('krs.store') }}">
                                    @csrf
                                    <input type="hidden" name="id_jadwal" value="{{ $jadwal->id_jadwal }}">
                                    <button class="add" data-course-button="{{ $jadwal->id_jadwal }}" type="submit" @disabled($penuh)>{{ $penuh ? 'Kelas penuh' : 'Tambah kelas' }}</button>
                                </form>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="empty">Belum ada jadwal kuliah yang tersedia untuk program studi Anda.</div>
                @endforelse
            </div>
        </section>

        <section>
            <div class="section-heading">
                <h2>Mata kuliah saya</h2>
                <span class="count">{{ $krsMahasiswa->count() }} kelas diambil</span>
            </div>
            @if ($krsMahasiswa->isEmpty())
                <div class="empty">Mata kuliah yang Anda tambahkan akan muncul di sini.</div>
            @else
                <div class="selected">
                    @foreach ($krsMahasiswa as $krs)
                        <div class="selected-row">
                            <div>
                                <div class="selected-name">{{ $krs->jadwalPerkuliahan->mataKuliah->nama_mk }}</div>
                                <div class="selected-meta">
                                    {{ $krs->jadwalPerkuliahan->mataKuliah->kode_mk }} ·
                                    {{ $krs->tahun_akademik }} {{ $krs->semester_tipe }} ·
                                    {{ $krs->jadwalPerkuliahan->hari }},
                                    {{ $krs->jadwalPerkuliahan->jam_mulai->format('H:i') }}
                                </div>
                            </div>
                            <span class="status">{{ $krs->status_persetujuan }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
    <script>
        const availabilityUrl = @json(route('krs.availability'));
        const availabilityStatus = document.getElementById('availability-status');

        async function refreshAvailability() {
            try {
                const response = await fetch(availabilityUrl, {
                    headers: { Accept: 'application/json' },
                    cache: 'no-store',
                });

                if (!response.ok) {
                    throw new Error(`Permintaan ketersediaan gagal: HTTP ${response.status}`);
                }

                const jadwals = await response.json();

                jadwals.forEach((jadwal) => {
                    const kapasitas = Number(jadwal.capacity);
                    const terisi = Number(jadwal.enrolled);
                    const sisa = Math.max(0, kapasitas - terisi);
                    const penuh = sisa === 0;
                    const persentase = kapasitas > 0 ? Math.min(100, (terisi / kapasitas) * 100) : 100;
                    const jumlahElement = document.querySelector(`[data-enrolled-count="${jadwal.id}"]`);
                    const sisaElement = document.querySelector(`[data-seat-remaining="${jadwal.id}"]`);
                    const progressElement = document.querySelector(`[data-seat-progress="${jadwal.id}"]`);
                    const tombol = document.querySelector(`[data-course-button="${jadwal.id}"]`);

                    if (jumlahElement) jumlahElement.textContent = `${terisi} / ${kapasitas}`;
                    if (sisaElement) sisaElement.textContent = penuh ? 'Kelas penuh' : `${sisa} kursi tersisa`;
                    if (progressElement) {
                        progressElement.style.width = `${persentase}%`;
                        progressElement.classList.toggle('full', penuh);
                    }
                    if (tombol && tombol.dataset.enrolled !== 'true') {
                        tombol.disabled = penuh;
                        tombol.textContent = penuh ? 'Kelas penuh' : 'Tambah kelas';
                    }
                });

                availabilityStatus.textContent = `Diperbarui ${new Date().toLocaleTimeString('id-ID')}`;
            } catch (error) {
                console.error('Gagal memperbarui kapasitas kelas.', error);
                availabilityStatus.textContent = 'Kapasitas gagal diperbarui. Periksa koneksi.';
            }
        }

        refreshAvailability();
        window.setInterval(refreshAvailability, 3000);
    </script>
</body>
</html>
