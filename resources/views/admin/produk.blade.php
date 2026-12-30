@extends('admin.layout')

@section('title', 'Katalog Produk')
@section('page_title', 'Katalog Produk')
@section('page_subtitle', 'Kelola mesin, suku cadang, kategori, dan spesifikasi teknis.')

@section('header_actions')
    <button type="button"
            onclick="openAdminModal('modalKategori')"
            class="hidden sm:inline-flex items-center justify-center gap-1.5 h-10 px-3.5 rounded-lg border border-line bg-white hover:border-graphite text-ink text-xs font-semibold transition-colors">
        <i class="fa-solid fa-layer-group text-[11px]" aria-hidden="true"></i>
        <span>Kategori</span>
    </button>
    <button type="button"
            onclick="openAdminModal('modalTambah')"
            class="inline-flex items-center justify-center gap-1.5 h-10 px-3.5 sm:px-4 rounded-lg bg-brand hover:bg-brand-hover text-ink text-xs font-bold transition-colors">
        <i class="fa-solid fa-plus text-[11px]" aria-hidden="true"></i>
        <span>Tambah Produk</span>
    </button>
@endsection

@section('content')
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="relative w-full sm:max-w-xs">
                <label for="cariProduk" class="sr-only">Cari produk</label>
                <i class="fa-solid fa-magnifying-glass text-muted text-xs absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true"></i>
                <input id="cariProduk"
                       type="search"
                       oninput="filterAdminTable('cariProduk', 'tbodyProduk')"
                       placeholder="Cari nama atau kategori…"
                       class="w-full h-10 pl-9 pr-3.5 rounded-lg bg-surface border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
            </div>
            <button type="button"
                    onclick="openAdminModal('modalKategori')"
                    class="sm:hidden inline-flex items-center justify-center gap-1.5 h-10 px-3.5 rounded-lg border border-line bg-white text-ink text-xs font-semibold">
                <i class="fa-solid fa-layer-group text-[11px]" aria-hidden="true"></i>
                <span>Tambah Kategori</span>
            </button>
        </div>

        <section class="bg-surface border border-line rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#FAFAF9] border-b border-line text-xs font-semibold text-muted">
                            <th class="py-3 px-4 sm:px-5 w-16 text-center whitespace-nowrap">ID</th>
                            <th class="py-3 px-4 w-24 text-center whitespace-nowrap">Foto</th>
                            <th class="py-3 px-4 min-w-[200px]">Produk</th>
                            <th class="py-3 px-4 whitespace-nowrap">Harga Jual</th>
                            <th class="py-3 px-4 min-w-[220px]">Ringkasan Teknis</th>
                            <th class="py-3 px-4 sm:px-5 w-28 text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyProduk" class="divide-y divide-line text-sm">
                        @forelse($dataProduk ?? [] as $p)
                            <tr data-search-row class="hover:bg-[#FAFAF9] transition-colors">
                                <td class="py-3.5 px-4 sm:px-5 text-center font-mono text-xs text-muted tabular-nums">#{{ $p->id }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="w-14 h-14 rounded-lg overflow-hidden bg-paper border border-line flex items-center justify-center mx-auto">
                                        @if($p->gambar)
                                            <img src="{{ asset('storage/' . $p->gambar) }}"
                                                 alt="{{ $p->nama_produk }}"
                                                 width="56"
                                                 height="56"
                                                 loading="lazy"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <i class="fa-solid fa-box-open text-[#A8A29E] text-lg" aria-hidden="true"></i>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-ink">{{ $p->nama_produk }}</div>
                                    <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded bg-brand-tint border border-[#FED7AA] text-[11px] font-medium text-brand-ink">
                                            {{ $p->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                                        </span>
                                        @if(($hasUnggulan ?? false) && $p->is_unggulan)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-brand text-[#111110] text-[11px] font-bold">
                                                <i class="fa-solid fa-star text-[9px]" aria-hidden="true"></i>
                                                Unggulan
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="font-mono text-sm font-semibold text-ink tabular-nums">
                                        Rp&nbsp;{{ number_format($p->harga, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    @php
                                        $specList = array_filter([
                                            $p->kapasitas ? 'Kap: ' . $p->kapasitas : null,
                                            $p->daya ? 'Daya: ' . $p->daya : null,
                                            $p->ukuran_roll ? 'Roll/Pisau: ' . $p->ukuran_roll : null,
                                        ]);
                                    @endphp
                                    @if(count($specList) > 0)
                                        <p class="font-mono text-xs text-graphite tabular-nums mb-1">{{ implode(' / ', $specList) }}</p>
                                    @endif
                                    <p class="text-xs text-muted line-clamp-2 max-w-sm">{{ $p->deskripsi }}</p>
                                </td>
                                <td class="py-3.5 px-4 sm:px-5">
                                    <div class="flex items-center justify-center gap-1.5">
                                        @if($hasUnggulan ?? false)
                                            <form action="{{ route('admin.produk.unggulan', $p->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        aria-label="{{ $p->is_unggulan ? 'Lepas unggulan ' . $p->nama_produk : 'Jadikan unggulan ' . $p->nama_produk }}"
                                                        title="{{ $p->is_unggulan ? 'Lepas dari Unggulan' : 'Jadikan Produk Unggulan' }}"
                                                        class="w-9 h-9 rounded-lg border flex items-center justify-center transition-colors {{ $p->is_unggulan ? 'border-brand bg-brand text-[#111110]' : 'border-line bg-white text-muted hover:border-brand hover:bg-brand-tint hover:text-brand-ink' }}">
                                                    <i class="{{ $p->is_unggulan ? 'fa-solid' : 'fa-regular' }} fa-star text-xs" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <button type="button"
                                                onclick="openAdminModal('modalEdit{{ $p->id }}')"
                                                aria-label="Edit produk {{ $p->nama_produk }}"
                                                class="w-9 h-9 rounded-lg border border-line bg-white text-graphite hover:border-brand hover:bg-brand-tint hover:text-brand-ink flex items-center justify-center transition-colors">
                                            <i class="fa-solid fa-pen text-xs" aria-hidden="true"></i>
                                        </button>
                                        <button type="button"
                                                onclick="openAdminModal('modalHapus{{ $p->id }}')"
                                                aria-label="Hapus produk {{ $p->nama_produk }}"
                                                class="w-9 h-9 rounded-lg border border-line bg-white text-muted hover:border-red-300 hover:bg-red-50 hover:text-red-700 flex items-center justify-center transition-colors">
                                            <i class="fa-solid fa-trash text-xs" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center">
                                    <div class="w-12 h-12 rounded-full bg-paper border border-line flex items-center justify-center mx-auto mb-3 text-muted">
                                        <i class="fa-solid fa-box-open" aria-hidden="true"></i>
                                    </div>
                                    <p class="font-display font-bold text-ink">Katalog produk kosong</p>
                                    <p class="text-sm text-muted mt-1">Tambahkan mesin atau suku cadang pertama Anda.</p>
                                </td>
                            </tr>
                        @endforelse
                        <tr data-search-empty class="hidden">
                            <td colspan="6" class="py-10 text-center text-sm text-muted">Tidak ada produk yang cocok dengan pencarian.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3.5 border-t border-line bg-[#FAFAF9] text-xs text-muted tabular-nums">
                Total varian produk: <strong class="text-ink">{{ count($dataProduk ?? []) }}</strong> item
            </div>
        </section>
    </div>
@endsection

@section('modals')
    <div id="modalTambah" class="admin-modal fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/55 backdrop-blur-[1px]" role="dialog" aria-modal="true" aria-labelledby="modalTambahTitle" aria-hidden="true">
        <div class="admin-modal-panel bg-surface border border-line rounded-xl w-full max-w-lg max-h-[90vh] flex flex-col shadow-xl overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-line flex items-center justify-between bg-[#FAFAF9] shrink-0">
                <h2 id="modalTambahTitle" class="font-display font-bold text-ink text-lg">Tambah Produk Baru</h2>
                <button type="button" onclick="closeAdminModal('modalTambah')" aria-label="Tutup modal" class="w-9 h-9 rounded-lg text-muted hover:bg-paper hover:text-ink flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>
            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col min-h-0 flex-1">
                @csrf
                <div class="p-5 sm:p-6 space-y-4 overflow-y-auto">
                    <div>
                        <label for="tambah-nama" class="block text-xs font-semibold text-ink mb-1.5">Nama Produk</label>
                        <input id="tambah-nama" type="text" name="nama_produk" required placeholder="Contoh: Mesin Press Roll 6 Inc…" class="w-full h-10 px-3.5 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tambah-kategori" class="block text-xs font-semibold text-ink mb-1.5">Kategori</label>
                            <select id="tambah-kategori" name="kategori_id" required class="w-full h-10 px-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink focus:border-brand-ink transition-colors">
                                <option value="" disabled selected>Pilih kategori…</option>
                                @foreach($dataKategori ?? [] as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="harga_display_tambah" class="block text-xs font-semibold text-ink mb-1.5">Harga Jual (Rp)</label>
                            <input id="harga_display_tambah" type="text" inputmode="numeric" oninput="formatRupiahInput(this, 'harga_raw_tambah')" required placeholder="1.500.000…" class="w-full h-10 px-3.5 rounded-lg bg-[#FAFAF9] border border-line font-mono text-base sm:text-sm text-ink tabular-nums placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
                            <input type="hidden" name="harga" id="harga_raw_tambah">
                        </div>
                    </div>

                    <div class="pt-3 border-t border-line">
                        <p class="text-xs font-semibold text-brand-ink mb-3">Spesifikasi Teknis (Opsional)</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="tambah-kapasitas" class="block text-xs font-medium text-muted mb-1">Kapasitas</label>
                                <input id="tambah-kapasitas" type="text" name="kapasitas" placeholder="15 kg…" class="w-full h-10 px-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
                            </div>
                            <div>
                                <label for="tambah-daya" class="block text-xs font-medium text-muted mb-1">Daya / Penggerak</label>
                                <input id="tambah-daya" type="text" name="daya" placeholder="Motor Listrik 1 PK…" class="w-full h-10 px-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
                            </div>
                            <div>
                                <label for="tambah-material" class="block text-xs font-medium text-muted mb-1">Material</label>
                                <input id="tambah-material" type="text" name="material" placeholder="Stainless / Besi Tebal…" class="w-full h-10 px-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
                            </div>
                            <div>
                                <label for="tambah-roll" class="block text-xs font-medium text-muted mb-1">Ukuran Roll / Pisau</label>
                                <input id="tambah-roll" type="text" name="ukuran_roll" placeholder="6 inc / 1,5–2,5 mm…" class="w-full h-10 px-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="tambah-dimensi" class="block text-xs font-medium text-muted mb-1">Dimensi (Tampil di Detail)</label>
                                <input id="tambah-dimensi" type="text" name="dimensi" placeholder="60 × 45 × 90 cm…" class="w-full h-10 px-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="tambah-deskripsi" class="block text-xs font-semibold text-ink mb-1.5">Deskripsi</label>
                        <textarea id="tambah-deskripsi" name="deskripsi" required rows="3" placeholder="Jelaskan kegunaan dan keunggulan mesin…" class="w-full p-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors resize-none"></textarea>
                    </div>
                    @if($hasUnggulan ?? false)
                        <label class="flex items-center gap-2.5 p-3 rounded-lg border border-line bg-[#FAFAF9] cursor-pointer hover:border-brand transition-colors">
                            <input type="checkbox" name="is_unggulan" value="1" class="w-4 h-4 accent-[#FE7F0C] rounded">
                            <span class="text-sm font-medium text-ink">Tampilkan sebagai Produk Unggulan di Beranda</span>
                        </label>
                    @endif
                    <div>
                        <label for="tambah-gambar" class="block text-xs font-semibold text-ink mb-1.5">Foto Produk (Opsional)</label>
                        <div id="produk-preview-wrap-tambah" class="hidden mb-2.5 w-28 h-28 rounded-lg overflow-hidden bg-paper border border-line">
                            <img id="produk-preview-img-tambah" src="" alt="Preview foto produk baru" width="112" height="112" class="w-full h-full object-cover">
                        </div>
                        <input id="tambah-gambar"
                               type="file"
                               name="gambar"
                               accept="image/*"
                               onchange="previewProdukImage(this, 'produk-preview-img-tambah', 'produk-preview-wrap-tambah')"
                               class="w-full text-sm text-muted">
                    </div>
                </div>
                <div class="px-5 sm:px-6 py-4 border-t border-line bg-[#FAFAF9] flex justify-end gap-2.5 shrink-0">
                    <button type="button" onclick="closeAdminModal('modalTambah')" class="h-10 px-4 rounded-lg border border-line bg-white hover:bg-paper text-ink text-sm font-medium transition-colors">Batal</button>
                    <button type="submit" class="h-10 px-5 rounded-lg bg-brand hover:bg-brand-hover text-ink text-sm font-bold transition-colors">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalKategori" class="admin-modal fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/55 backdrop-blur-[1px]" role="dialog" aria-modal="true" aria-labelledby="modalKategoriTitle" aria-hidden="true">
        <div class="admin-modal-panel bg-surface border border-line rounded-xl w-full max-w-md shadow-xl overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-line flex items-center justify-between bg-[#FAFAF9]">
                <h2 id="modalKategoriTitle" class="font-display font-bold text-ink text-lg">Tambah Kategori Baru</h2>
                <button type="button" onclick="closeAdminModal('modalKategori')" aria-label="Tutup modal" class="w-9 h-9 rounded-lg text-muted hover:bg-paper hover:text-ink flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>
            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf
                <div class="p-5 sm:p-6">
                    <label for="kategori-nama" class="block text-xs font-semibold text-ink mb-1.5">Nama Kategori</label>
                    <input id="kategori-nama" type="text" name="nama_kategori" required placeholder="Contoh: Suku Cadang…" class="w-full h-10 px-3.5 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
                </div>
                <div class="px-5 sm:px-6 py-4 border-t border-line bg-[#FAFAF9] flex justify-end gap-2.5">
                    <button type="button" onclick="closeAdminModal('modalKategori')" class="h-10 px-4 rounded-lg border border-line bg-white hover:bg-paper text-ink text-sm font-medium transition-colors">Batal</button>
                    <button type="submit" class="h-10 px-5 rounded-lg bg-brand hover:bg-brand-hover text-ink text-sm font-bold transition-colors">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>

    @foreach($dataProduk ?? [] as $p)
        <div id="modalEdit{{ $p->id }}" class="admin-modal fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/55 backdrop-blur-[1px]" role="dialog" aria-modal="true" aria-labelledby="modalEditTitle{{ $p->id }}" aria-hidden="true">
            <div class="admin-modal-panel bg-surface border border-line rounded-xl w-full max-w-lg max-h-[90vh] flex flex-col shadow-xl overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-line flex items-center justify-between bg-[#FAFAF9] shrink-0">
                    <h2 id="modalEditTitle{{ $p->id }}" class="font-display font-bold text-ink text-lg">Edit Produk</h2>
                    <button type="button" onclick="closeAdminModal('modalEdit{{ $p->id }}')" aria-label="Tutup modal" class="w-9 h-9 rounded-lg text-muted hover:bg-paper hover:text-ink flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>
                <form action="{{ route('admin.produk.update', $p->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col min-h-0 flex-1">
                    @csrf
                    @method('PUT')
                    <div class="p-5 sm:p-6 space-y-4 overflow-y-auto">
                        <div>
                            <label for="edit-nama-{{ $p->id }}" class="block text-xs font-semibold text-ink mb-1.5">Nama Produk</label>
                            <input id="edit-nama-{{ $p->id }}" type="text" name="nama_produk" value="{{ $p->nama_produk }}" required class="w-full h-10 px-3.5 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink focus:border-brand-ink transition-colors">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="edit-kat-{{ $p->id }}" class="block text-xs font-semibold text-ink mb-1.5">Kategori</label>
                                <select id="edit-kat-{{ $p->id }}" name="kategori_id" required class="w-full h-10 px-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink focus:border-brand-ink transition-colors">
                                    @foreach($dataKategori ?? [] as $kat)
                                        <option value="{{ $kat->id }}" {{ $p->kategori_id == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="harga_display_{{ $p->id }}" class="block text-xs font-semibold text-ink mb-1.5">Harga Jual (Rp)</label>
                                <input id="harga_display_{{ $p->id }}" type="text" inputmode="numeric" oninput="formatRupiahInput(this, 'harga_raw_{{ $p->id }}')" value="{{ number_format($p->harga, 0, '', '.') }}" required class="w-full h-10 px-3.5 rounded-lg bg-[#FAFAF9] border border-line font-mono text-base sm:text-sm text-ink tabular-nums focus:border-brand-ink transition-colors">
                                <input type="hidden" name="harga" id="harga_raw_{{ $p->id }}" value="{{ $p->harga }}">
                            </div>
                        </div>

                        <div class="pt-3 border-t border-line">
                            <p class="text-xs font-semibold text-brand-ink mb-3">Spesifikasi Teknis (Opsional)</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="edit-kap-{{ $p->id }}" class="block text-xs font-medium text-muted mb-1">Kapasitas</label>
                                    <input id="edit-kap-{{ $p->id }}" type="text" name="kapasitas" value="{{ $p->kapasitas }}" placeholder="15 kg…" class="w-full h-10 px-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
                                </div>
                                <div>
                                    <label for="edit-daya-{{ $p->id }}" class="block text-xs font-medium text-muted mb-1">Daya / Penggerak</label>
                                    <input id="edit-daya-{{ $p->id }}" type="text" name="daya" value="{{ $p->daya }}" placeholder="Motor Listrik 1 PK…" class="w-full h-10 px-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
                                </div>
                                <div>
                                    <label for="edit-mat-{{ $p->id }}" class="block text-xs font-medium text-muted mb-1">Material</label>
                                    <input id="edit-mat-{{ $p->id }}" type="text" name="material" value="{{ $p->material }}" placeholder="Stainless / Besi Tebal…" class="w-full h-10 px-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
                                </div>
                                <div>
                                    <label for="edit-roll-{{ $p->id }}" class="block text-xs font-medium text-muted mb-1">Ukuran Roll / Pisau</label>
                                    <input id="edit-roll-{{ $p->id }}" type="text" name="ukuran_roll" value="{{ $p->ukuran_roll }}" placeholder="6 inc / 1,5–2,5 mm…" class="w-full h-10 px-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="edit-dim-{{ $p->id }}" class="block text-xs font-medium text-muted mb-1">Dimensi (Tampil di Detail)</label>
                                    <input id="edit-dim-{{ $p->id }}" type="text" name="dimensi" value="{{ $p->dimensi }}" placeholder="60 × 45 × 90 cm…" class="w-full h-10 px-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="edit-desk-{{ $p->id }}" class="block text-xs font-semibold text-ink mb-1.5">Deskripsi</label>
                            <textarea id="edit-desk-{{ $p->id }}" name="deskripsi" required rows="3" class="w-full p-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink focus:border-brand-ink transition-colors resize-none">{{ $p->deskripsi }}</textarea>
                        </div>
                        @if($hasUnggulan ?? false)
                            <label class="flex items-center gap-2.5 p-3 rounded-lg border border-line bg-[#FAFAF9] cursor-pointer hover:border-brand transition-colors">
                                <input type="checkbox" name="is_unggulan" value="1" {{ $p->is_unggulan ? 'checked' : '' }} class="w-4 h-4 accent-[#FE7F0C] rounded">
                                <span class="text-sm font-medium text-ink">Tampilkan sebagai Produk Unggulan di Beranda</span>
                            </label>
                        @endif
                        <div>
                            <label for="edit-gambar-{{ $p->id }}" class="block text-xs font-semibold text-ink mb-1.5">Perbarui Foto (Opsional)</label>
                            <div id="produk-preview-wrap-edit-{{ $p->id }}" class="{{ $p->gambar ? '' : 'hidden' }} mb-2.5 flex items-center gap-3">
                                <div class="w-24 h-24 rounded-lg overflow-hidden bg-paper border border-line shrink-0">
                                    <img id="produk-preview-img-edit-{{ $p->id }}"
                                         src="{{ $p->gambar ? asset('storage/' . $p->gambar) : '' }}"
                                         alt="Foto produk {{ $p->nama_produk }}"
                                         width="96"
                                         height="96"
                                         class="w-full h-full object-cover">
                                </div>
                                <p id="produk-preview-note-edit-{{ $p->id }}" class="text-xs text-muted">Foto saat ini. Pilih file baru jika ingin mengganti.</p>
                            </div>
                            <input id="edit-gambar-{{ $p->id }}"
                                   type="file"
                                   name="gambar"
                                   accept="image/*"
                                   onchange="previewProdukImage(this, 'produk-preview-img-edit-{{ $p->id }}', 'produk-preview-wrap-edit-{{ $p->id }}', 'produk-preview-note-edit-{{ $p->id }}')"
                                   class="w-full text-sm text-muted">
                        </div>
                    </div>
                    <div class="px-5 sm:px-6 py-4 border-t border-line bg-[#FAFAF9] flex justify-end gap-2.5 shrink-0">
                        <button type="button" onclick="closeAdminModal('modalEdit{{ $p->id }}')" class="h-10 px-4 rounded-lg border border-line bg-white hover:bg-paper text-ink text-sm font-medium transition-colors">Batal</button>
                        <button type="submit" class="h-10 px-5 rounded-lg bg-brand hover:bg-brand-hover text-ink text-sm font-bold transition-colors">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        <div id="modalHapus{{ $p->id }}" class="admin-modal fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/55 backdrop-blur-[1px]" role="dialog" aria-modal="true" aria-labelledby="modalHapusTitle{{ $p->id }}" aria-hidden="true">
            <div class="admin-modal-panel bg-surface border border-line rounded-xl w-full max-w-sm shadow-xl overflow-hidden">
                <div class="p-6 text-center">
                    <div class="w-12 h-12 rounded-full bg-red-50 border border-red-200 text-red-700 flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                    </div>
                    <h2 id="modalHapusTitle{{ $p->id }}" class="font-display font-bold text-ink text-lg">Hapus Produk?</h2>
                    <p class="text-sm text-muted mt-2">
                        Produk <strong class="text-ink">{{ $p->nama_produk }}</strong> akan dihapus dari katalog penjualan.
                    </p>
                </div>
                <div class="px-5 py-4 border-t border-line bg-[#FAFAF9] flex gap-2.5">
                    <button type="button" onclick="closeAdminModal('modalHapus{{ $p->id }}')" class="flex-1 h-10 rounded-lg border border-line bg-white hover:bg-paper text-ink text-sm font-medium transition-colors">Batal</button>
                    <form action="{{ route('admin.produk.destroy', $p->id) }}" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full h-10 rounded-lg bg-red-700 hover:bg-red-800 text-white text-sm font-semibold transition-colors">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('scripts')
    <script>
        function previewProdukImage(input, imgId, wrapId, noteId) {
            const img = document.getElementById(imgId);
            const wrap = document.getElementById(wrapId);
            const note = noteId ? document.getElementById(noteId) : null;
            if (!img || !wrap || !input.files || !input.files[0]) return;
            img.src = URL.createObjectURL(input.files[0]);
            wrap.classList.remove('hidden');
            if (note) note.textContent = 'Preview foto baru (belum disimpan).';
        }
    </script>
@endpush
