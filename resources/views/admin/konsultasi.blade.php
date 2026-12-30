@extends('admin.layout')

@section('title', 'Riwayat Tiket')
@section('page_title', 'Riwayat Tiket')
@section('page_subtitle', 'Arsip tiket konsultasi dari fitur pelanggan sebelumnya (tidak menerima tiket baru).')

@section('content')
    <div class="space-y-4">
        <div class="relative w-full sm:max-w-xs">
            <label for="inputCariTiket" class="sr-only">Cari tiket konsultasi</label>
            <i class="fa-solid fa-magnifying-glass text-muted text-xs absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true"></i>
            <input id="inputCariTiket"
                   type="search"
                   oninput="filterAdminTable('inputCariTiket', 'tbodyKonsultasi')"
                   placeholder="Cari tiket, nama, atau keluhan…"
                   class="w-full h-10 pl-9 pr-3.5 rounded-lg bg-surface border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
        </div>

        <section class="bg-surface border border-line rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#FAFAF9] border-b border-line text-xs font-semibold text-muted">
                            <th class="py-3 px-4 sm:px-5 text-center whitespace-nowrap">Kode Tiket</th>
                            <th class="py-3 px-4 min-w-[180px]">Pelanggan</th>
                            <th class="py-3 px-4 min-w-[240px]">Kendala / Keluhan</th>
                            <th class="py-3 px-4 text-center whitespace-nowrap">Status</th>
                            <th class="py-3 px-4 sm:px-5 w-28 text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyKonsultasi" class="divide-y divide-line text-sm">
                        @forelse($dataKonsultasi as $k)
                            <tr data-search-row class="hover:bg-[#FAFAF9] transition-colors">
                                <td class="py-3.5 px-4 sm:px-5 text-center font-mono text-xs font-medium text-ink whitespace-nowrap tabular-nums">{{ $k->kode_tiket }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-semibold text-ink">{{ $k->pelanggan->nama_lengkap ?? 'Pelanggan Dihapus' }}</div>
                                    <div class="font-mono text-[11px] text-muted mt-0.5 tabular-nums">{{ $k->created_at ? date('d M Y, H:i', strtotime($k->created_at)) : '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-ink text-sm">{{ $k->judul_kendala }}</div>
                                    <p class="text-xs text-muted truncate max-w-[280px] mt-0.5">{{ $k->pesan_pelanggan }}</p>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if($k->status === 'pending')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-brand-tint border border-[#FED7AA] text-brand-ink text-xs font-semibold">Pending</span>
                                    @elseif($k->status === 'dibalas')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-blue-50 border border-blue-200 text-blue-800 text-xs font-semibold">Dibalas</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">Selesai</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 sm:px-5">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button type="button"
                                                onclick="openAdminModal('modalBalas{{ $k->id }}')"
                                                aria-label="Buka tiket {{ $k->kode_tiket }}"
                                                title="Lihat / tindak lanjuti tiket"
                                                class="w-9 h-9 rounded-lg border border-line bg-white text-graphite hover:border-brand hover:bg-brand-tint hover:text-brand-ink inline-flex items-center justify-center transition-colors">
                                            <i class="fa-solid fa-reply text-xs" aria-hidden="true"></i>
                                        </button>
                                        <button type="button"
                                                onclick="openAdminModal('modalHapusTiket{{ $k->id }}')"
                                                aria-label="Hapus tiket {{ $k->kode_tiket }}"
                                                title="Hapus tiket"
                                                class="w-9 h-9 rounded-lg border border-line bg-white text-muted hover:border-red-300 hover:bg-red-50 hover:text-red-700 inline-flex items-center justify-center transition-colors">
                                            <i class="fa-solid fa-trash-can text-xs" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-16 text-center">
                                    <div class="w-12 h-12 rounded-full bg-paper border border-line flex items-center justify-center mx-auto mb-3 text-muted">
                                        <i class="fa-solid fa-inbox" aria-hidden="true"></i>
                                    </div>
                                    <p class="font-display font-bold text-ink">Belum ada riwayat tiket</p>
                                    <p class="text-sm text-muted mt-1">Arsip konsultasi lama akan tampil di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                        <tr data-search-empty class="hidden">
                            <td colspan="5" class="py-10 text-center text-sm text-muted">Tidak ada tiket yang cocok dengan pencarian.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3.5 border-t border-line bg-[#FAFAF9] text-xs text-muted tabular-nums">
                Total arsip tiket: <strong class="text-ink">{{ count($dataKonsultasi) }}</strong>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @foreach($dataKonsultasi as $k)
        @php
            $rawWa = $k->pelanggan->no_wa ?? '';
            $waDigits = preg_replace('/\D/', '', $rawWa);
            if (str_starts_with($waDigits, '0')) {
                $waDigits = '62' . substr($waDigits, 1);
            }
            $namaPlg = $k->pelanggan->nama_lengkap ?? 'Pelanggan';
            $waText = 'Halo ' . $namaPlg . ', menindaklanjuti tiket #' . $k->kode_tiket . ' (' . $k->judul_kendala . ') di Bengkel Mas Das Balai Karya. ';
            $waUrl = $waDigits ? 'https://wa.me/' . $waDigits . '?text=' . rawurlencode($waText) : '';
        @endphp

        <div id="modalBalas{{ $k->id }}" class="admin-modal fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/55 backdrop-blur-[1px]" role="dialog" aria-modal="true" aria-labelledby="modalBalasTitle{{ $k->id }}" aria-hidden="true">
            <div class="admin-modal-panel bg-surface border border-line rounded-xl w-full max-w-2xl max-h-[90vh] flex flex-col shadow-xl overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-line flex items-start justify-between gap-4 bg-[#FAFAF9] shrink-0">
                    <div>
                        <h2 id="modalBalasTitle{{ $k->id }}" class="font-display font-bold text-ink text-lg">Tiket #{{ $k->kode_tiket }}</h2>
                        <p class="text-xs text-muted mt-0.5 tabular-nums">
                            <strong class="text-ink">{{ $k->pelanggan->nama_lengkap ?? 'Tidak diketahui' }}</strong> ({{ $rawWa !== '' ? $rawWa : '-' }})
                        </p>
                    </div>
                    <button type="button" onclick="closeAdminModal('modalBalas{{ $k->id }}')" aria-label="Tutup modal" class="w-9 h-9 rounded-lg text-muted hover:bg-paper hover:text-ink flex items-center justify-center transition-colors shrink-0">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="p-5 sm:p-6 overflow-y-auto space-y-5">
                    <div class="bg-paper border border-line rounded-lg p-4">
                        <h3 class="font-semibold text-ink text-sm mb-1.5">{{ $k->judul_kendala }}</h3>
                        <p class="text-sm text-muted leading-relaxed whitespace-pre-line break-words">{{ $k->pesan_pelanggan }}</p>

                        @if($k->gambar_kendala)
                            <div class="mt-4 pt-3 border-t border-line">
                                <p class="text-xs font-semibold text-muted mb-2">Lampiran Foto Kendala</p>
                                <a href="{{ asset('storage/' . $k->gambar_kendala) }}" target="_blank" rel="noopener noreferrer" class="inline-block">
                                    <img src="{{ asset('storage/' . $k->gambar_kendala) }}"
                                         alt="Foto kendala untuk tiket {{ $k->kode_tiket }}"
                                         width="320"
                                         height="192"
                                         loading="lazy"
                                         class="rounded-lg max-h-48 w-auto border border-line hover:border-brand transition-colors object-cover">
                                </a>
                            </div>
                        @endif
                    </div>

                    <form action="{{ route('admin.konsultasi.balas', $k->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="balasan-{{ $k->id }}" class="block text-xs font-semibold text-ink mb-1.5">Catatan / Balasan Admin</label>
                            <textarea id="balasan-{{ $k->id }}"
                                      name="balasan_admin"
                                      rows="4"
                                      required
                                      placeholder="Catat hasil tindak lanjut atau estimasi pengerjaan…"
                                      class="w-full p-3 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors resize-none">{{ $k->balasan_admin }}</textarea>
                            <p class="text-[11px] text-muted mt-1.5">Catatan disimpan sebagai arsip. Untuk menghubungi pelanggan langsung, gunakan tombol WhatsApp.</p>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2.5">
                            @if($waUrl)
                                <a href="{{ $waUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="h-10 px-4 rounded-lg border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-[#15803D] text-sm font-semibold inline-flex items-center gap-2 transition-colors">
                                    <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
                                    <span>Hubungi via WA</span>
                                </a>
                            @else
                                <span></span>
                            @endif

                            <div class="flex items-center gap-2.5">
                                <button type="button" onclick="closeAdminModal('modalBalas{{ $k->id }}')" class="h-10 px-4 rounded-lg border border-line bg-white hover:bg-paper text-ink text-sm font-medium transition-colors">Batal</button>
                                <button type="submit" class="h-10 px-5 rounded-lg bg-brand hover:bg-brand-hover text-ink text-sm font-bold inline-flex items-center gap-2 transition-colors">
                                    <i class="fa-solid fa-check-double text-xs" aria-hidden="true"></i>
                                    <span>Simpan &amp; Selesaikan</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="modalHapusTiket{{ $k->id }}" class="admin-modal fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/55 backdrop-blur-[1px]" role="dialog" aria-modal="true" aria-labelledby="modalHapusTiketTitle{{ $k->id }}" aria-hidden="true">
            <div class="admin-modal-panel bg-surface border border-line rounded-xl w-full max-w-sm shadow-xl overflow-hidden">
                <div class="p-6 text-center">
                    <div class="w-12 h-12 rounded-full bg-red-50 border border-red-200 text-red-700 flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                    </div>
                    <h2 id="modalHapusTiketTitle{{ $k->id }}" class="font-display font-bold text-ink text-lg">Hapus Riwayat Tiket?</h2>
                    <p class="text-sm text-muted mt-2">
                        Tiket <strong class="text-ink font-mono">#{{ $k->kode_tiket }}</strong> akan dihapus permanen dari arsip.
                    </p>
                </div>
                <div class="px-5 py-4 border-t border-line bg-[#FAFAF9] flex gap-2.5">
                    <button type="button" onclick="closeAdminModal('modalHapusTiket{{ $k->id }}')" class="flex-1 h-10 rounded-lg border border-line bg-white hover:bg-paper text-ink text-sm font-medium transition-colors">Batal</button>
                    <form action="{{ route('admin.konsultasi.destroy', $k->id) }}" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full h-10 rounded-lg bg-red-700 hover:bg-red-800 text-white text-sm font-semibold transition-colors">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
