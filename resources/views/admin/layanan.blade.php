@extends('admin.layout')

@section('title', 'Master Layanan')
@section('page_title', 'Master Layanan')
@section('page_subtitle', 'Kelola jenis servis yang ditawarkan bengkel kepada pelanggan.')

@section('header_actions')
    <button type="button"
            onclick="openAdminModal('modalTambah')"
            class="inline-flex items-center justify-center gap-1.5 h-10 px-3.5 sm:px-4 rounded-lg bg-brand hover:bg-brand-hover text-ink text-xs font-bold transition-colors">
        <i class="fa-solid fa-plus text-[11px]" aria-hidden="true"></i>
        <span>Tambah Layanan</span>
    </button>
@endsection

@section('content')
    <div class="space-y-4">
        <div class="relative w-full sm:max-w-xs">
            <label for="inputCariLayanan" class="sr-only">Cari layanan</label>
            <i class="fa-solid fa-magnifying-glass text-muted text-xs absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true"></i>
            <input id="inputCariLayanan"
                   type="search"
                   oninput="filterAdminTable('inputCariLayanan', 'tbodyLayanan')"
                   placeholder="Cari layanan…"
                   class="w-full h-10 pl-9 pr-3.5 rounded-lg bg-surface border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
        </div>

        <section class="bg-surface border border-line rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#FAFAF9] border-b border-line text-xs font-semibold text-muted">
                            <th class="py-3 px-4 sm:px-5 w-16 text-center whitespace-nowrap">ID</th>
                            <th class="py-3 px-4 w-28 whitespace-nowrap">Foto</th>
                            <th class="py-3 px-4 min-w-[180px]">Nama Layanan</th>
                            <th class="py-3 px-4 min-w-[240px]">Deskripsi</th>
                            <th class="py-3 px-4 sm:px-5 w-28 text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyLayanan" class="divide-y divide-line text-sm">
                        @forelse($dataLayanan as $l)
                            <tr data-search-row class="hover:bg-[#FAFAF9] transition-colors">
                                <td class="py-3.5 px-4 sm:px-5 text-center font-mono text-xs text-muted tabular-nums">#{{ $l->id }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="w-20 h-14 rounded-lg overflow-hidden bg-paper border border-line flex items-center justify-center">
                                        @if($l->gambar)
                                            <img src="{{ asset('storage/' . $l->gambar) }}"
                                                 alt="{{ $l->nama_layanan }}"
                                                 width="80"
                                                 height="56"
                                                 loading="lazy"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <i class="fa-regular fa-image text-[#A8A29E] text-lg" aria-hidden="true"></i>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-ink">{{ $l->nama_layanan }}</div>
                                    <div class="font-mono text-[11px] text-muted mt-0.5 tabular-nums">SRV-{{ str_pad((string) $l->id, 2, '0', STR_PAD_LEFT) }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-muted leading-relaxed">
                                    <p class="line-clamp-2 max-w-lg">{{ $l->deskripsi }}</p>
                                </td>
                                <td class="py-3.5 px-4 sm:px-5">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button type="button"
                                                onclick="openAdminModal('modalEdit{{ $l->id }}')"
                                                aria-label="Edit layanan {{ $l->nama_layanan }}"
                                                class="w-9 h-9 rounded-lg border border-line bg-white text-graphite hover:border-brand hover:bg-brand-tint hover:text-brand-ink flex items-center justify-center transition-colors">
                                            <i class="fa-solid fa-pen text-xs" aria-hidden="true"></i>
                                        </button>
                                        <button type="button"
                                                onclick="openAdminModal('modalHapusLayanan{{ $l->id }}')"
                                                aria-label="Hapus layanan {{ $l->nama_layanan }}"
                                                class="w-9 h-9 rounded-lg border border-line bg-white text-muted hover:border-red-300 hover:bg-red-50 hover:text-red-700 flex items-center justify-center transition-colors">
                                            <i class="fa-solid fa-trash text-xs" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-16 text-center">
                                    <div class="w-12 h-12 rounded-full bg-paper border border-line flex items-center justify-center mx-auto mb-3 text-muted">
                                        <i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i>
                                    </div>
                                    <p class="font-display font-bold text-ink">Belum ada layanan</p>
                                    <p class="text-sm text-muted mt-1">Tambahkan jenis layanan servis pertama Anda.</p>
                                </td>
                            </tr>
                        @endforelse
                        <tr data-search-empty class="hidden">
                            <td colspan="5" class="py-10 text-center text-sm text-muted">Tidak ada layanan yang cocok dengan pencarian.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3.5 border-t border-line bg-[#FAFAF9] text-xs text-muted tabular-nums">
                Total layanan terdaftar: <strong class="text-ink">{{ count($dataLayanan) }}</strong>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    <div id="modalTambah" class="admin-modal fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/55 backdrop-blur-[1px]" role="dialog" aria-modal="true" aria-labelledby="modalTambahLayananTitle" aria-hidden="true">
        <div class="admin-modal-panel bg-surface border border-line rounded-xl w-full max-w-lg max-h-[90vh] flex flex-col shadow-xl overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-line flex items-center justify-between bg-[#FAFAF9] shrink-0">
                <h2 id="modalTambahLayananTitle" class="font-display font-bold text-ink text-lg">Tambah Layanan Baru</h2>
                <button type="button" onclick="closeAdminModal('modalTambah')" aria-label="Tutup modal" class="w-9 h-9 rounded-lg text-muted hover:bg-paper hover:text-ink flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>
            <form action="{{ route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col min-h-0 flex-1">
                @csrf
                <div class="p-5 sm:p-6 space-y-4 overflow-y-auto">
                    <div>
                        <label for="tambah-layanan-nama" class="block text-xs font-semibold text-ink mb-1.5">Nama Layanan</label>
                        <input id="tambah-layanan-nama" type="text" name="nama_layanan" required placeholder="Contoh: Servis Rutin…" class="w-full h-10 px-3.5 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
                    </div>
                    <div>
                        <label for="tambah-layanan-desk" class="block text-xs font-semibold text-ink mb-1.5">Deskripsi Pengerjaan</label>
                        <textarea id="tambah-layanan-desk" name="deskripsi" required rows="4" placeholder="Jelaskan cakupan servis…" class="w-full p-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors resize-none"></textarea>
                    </div>
                    <div>
                        <label for="tambah-layanan-gambar" class="block text-xs font-semibold text-ink mb-1.5">Foto Layanan (Opsional)</label>
                        <div id="preview-wrap-tambah" class="hidden mb-2.5 w-32 h-24 rounded-lg overflow-hidden bg-paper border border-line">
                            <img id="preview-img-tambah" src="" alt="Preview foto layanan baru" width="128" height="96" class="w-full h-full object-cover">
                        </div>
                        <input id="tambah-layanan-gambar"
                               type="file"
                               name="gambar"
                               accept="image/*"
                               onchange="previewLayananImage(this, 'preview-img-tambah', 'preview-wrap-tambah')"
                               class="w-full text-sm text-muted">
                    </div>
                </div>
                <div class="px-5 sm:px-6 py-4 border-t border-line bg-[#FAFAF9] flex justify-end gap-2.5 shrink-0">
                    <button type="button" onclick="closeAdminModal('modalTambah')" class="h-10 px-4 rounded-lg border border-line bg-white hover:bg-paper text-ink text-sm font-medium transition-colors">Batal</button>
                    <button type="submit" class="h-10 px-5 rounded-lg bg-brand hover:bg-brand-hover text-ink text-sm font-bold transition-colors">Simpan Layanan</button>
                </div>
            </form>
        </div>
    </div>

    @foreach($dataLayanan as $l)
        <div id="modalEdit{{ $l->id }}" class="admin-modal fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/55 backdrop-blur-[1px]" role="dialog" aria-modal="true" aria-labelledby="modalEditLayananTitle{{ $l->id }}" aria-hidden="true">
            <div class="admin-modal-panel bg-surface border border-line rounded-xl w-full max-w-lg max-h-[90vh] flex flex-col shadow-xl overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-line flex items-center justify-between bg-[#FAFAF9] shrink-0">
                    <h2 id="modalEditLayananTitle{{ $l->id }}" class="font-display font-bold text-ink text-lg">Edit Layanan</h2>
                    <button type="button" onclick="closeAdminModal('modalEdit{{ $l->id }}')" aria-label="Tutup modal" class="w-9 h-9 rounded-lg text-muted hover:bg-paper hover:text-ink flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>
                <form action="{{ route('admin.layanan.update', $l->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col min-h-0 flex-1">
                    @csrf
                    @method('PUT')
                    <div class="p-5 sm:p-6 space-y-4 overflow-y-auto">
                        <div>
                            <label for="edit-layanan-nama-{{ $l->id }}" class="block text-xs font-semibold text-ink mb-1.5">Nama Layanan</label>
                            <input id="edit-layanan-nama-{{ $l->id }}" type="text" name="nama_layanan" value="{{ $l->nama_layanan }}" required class="w-full h-10 px-3.5 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink focus:border-brand-ink transition-colors">
                        </div>
                        <div>
                            <label for="edit-layanan-desk-{{ $l->id }}" class="block text-xs font-semibold text-ink mb-1.5">Deskripsi Pengerjaan</label>
                            <textarea id="edit-layanan-desk-{{ $l->id }}" name="deskripsi" required rows="4" class="w-full p-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink focus:border-brand-ink transition-colors resize-none">{{ $l->deskripsi }}</textarea>
                        </div>
                        <div>
                            <label for="edit-layanan-gambar-{{ $l->id }}" class="block text-xs font-semibold text-ink mb-1.5">Perbarui Foto (Opsional)</label>
                            <div id="preview-wrap-edit-{{ $l->id }}" class="{{ $l->gambar ? '' : 'hidden' }} mb-2.5 flex items-center gap-3">
                                <div class="w-28 h-20 rounded-lg overflow-hidden bg-paper border border-line shrink-0">
                                    <img id="preview-img-edit-{{ $l->id }}"
                                         src="{{ $l->gambar ? asset('storage/' . $l->gambar) : '' }}"
                                         alt="Foto layanan {{ $l->nama_layanan }}"
                                         width="112"
                                         height="80"
                                         class="w-full h-full object-cover">
                                </div>
                                <p id="preview-note-edit-{{ $l->id }}" class="text-xs text-muted">Foto saat ini. Pilih file baru jika ingin mengganti.</p>
                            </div>
                            <input id="edit-layanan-gambar-{{ $l->id }}"
                                   type="file"
                                   name="gambar"
                                   accept="image/*"
                                   onchange="previewLayananImage(this, 'preview-img-edit-{{ $l->id }}', 'preview-wrap-edit-{{ $l->id }}', 'preview-note-edit-{{ $l->id }}')"
                                   class="w-full text-sm text-muted">
                        </div>
                    </div>
                    <div class="px-5 sm:px-6 py-4 border-t border-line bg-[#FAFAF9] flex justify-end gap-2.5 shrink-0">
                        <button type="button" onclick="closeAdminModal('modalEdit{{ $l->id }}')" class="h-10 px-4 rounded-lg border border-line bg-white hover:bg-paper text-ink text-sm font-medium transition-colors">Batal</button>
                        <button type="submit" class="h-10 px-5 rounded-lg bg-brand hover:bg-brand-hover text-ink text-sm font-bold transition-colors">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        <div id="modalHapusLayanan{{ $l->id }}" class="admin-modal fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/55 backdrop-blur-[1px]" role="dialog" aria-modal="true" aria-labelledby="modalHapusLayananTitle{{ $l->id }}" aria-hidden="true">
            <div class="admin-modal-panel bg-surface border border-line rounded-xl w-full max-w-sm shadow-xl overflow-hidden">
                <div class="p-6 text-center">
                    <div class="w-12 h-12 rounded-full bg-red-50 border border-red-200 text-red-700 flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                    </div>
                    <h2 id="modalHapusLayananTitle{{ $l->id }}" class="font-display font-bold text-ink text-lg">Hapus Layanan?</h2>
                    <p class="text-sm text-muted mt-2">
                        Layanan <strong class="text-ink">{{ $l->nama_layanan }}</strong> akan dihapus permanen.
                    </p>
                </div>
                <div class="px-5 py-4 border-t border-line bg-[#FAFAF9] flex gap-2.5">
                    <button type="button" onclick="closeAdminModal('modalHapusLayanan{{ $l->id }}')" class="flex-1 h-10 rounded-lg border border-line bg-white hover:bg-paper text-ink text-sm font-medium transition-colors">Batal</button>
                    <form action="{{ route('admin.layanan.destroy', $l->id) }}" method="POST" class="flex-1">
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
        function previewLayananImage(input, imgId, wrapId, noteId) {
            const img = document.getElementById(imgId);
            const wrap = document.getElementById(wrapId);
            const note = noteId ? document.getElementById(noteId) : null;
            if (!img || !wrap || !input.files || !input.files[0]) return;
            const url = URL.createObjectURL(input.files[0]);
            img.src = url;
            wrap.classList.remove('hidden');
            if (note) note.textContent = 'Preview foto baru (belum disimpan).';
        }
    </script>
@endpush
