@extends('admin.layout')

@section('title', 'Pesan Masuk')
@section('page_title', 'Pesan Masuk')
@section('page_subtitle', 'Pesan dan pertanyaan dari formulir halaman Kontak website.')

@section('content')
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="relative w-full sm:max-w-xs">
                <label for="inputCariKontak" class="sr-only">Cari pesan kontak</label>
                <i class="fa-solid fa-magnifying-glass text-muted text-xs absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true"></i>
                <input id="inputCariKontak"
                       type="search"
                       oninput="filterAdminTable('inputCariKontak', 'tbodyKontak')"
                       placeholder="Cari pengirim, topik, atau pesan…"
                       class="w-full h-10 pl-9 pr-3.5 rounded-lg bg-surface border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
            </div>

            @if(($hasStatus ?? false) && count($dataKontak) > 0)
                @php
                    $jmlBaru = $dataKontak->filter(fn ($row) => ($row->status ?? 'baru') !== 'dibalas')->count();
                @endphp
                <div class="text-xs text-muted tabular-nums">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-brand-tint border border-[#FED7AA] text-brand-ink font-semibold">
                        {{ $jmlBaru }} pesan baru
                    </span>
                </div>
            @endif
        </div>

        <section class="bg-surface border border-line rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#FAFAF9] border-b border-line text-xs font-semibold text-muted">
                            <th class="py-3 px-4 sm:px-5 w-14 text-center whitespace-nowrap">No</th>
                            <th class="py-3 px-4 min-w-[170px]">Pengirim</th>
                            <th class="py-3 px-4 whitespace-nowrap">Topik</th>
                            <th class="py-3 px-4 min-w-[220px]">Isi Pesan</th>
                            <th class="py-3 px-4 text-center whitespace-nowrap">Status &amp; Waktu</th>
                            <th class="py-3 px-4 sm:px-5 w-36 text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyKontak" class="divide-y divide-line text-sm">
                        @forelse($dataKontak as $index => $k)
                            @php
                                $waDigits = preg_replace('/\D/', '', $k->no_wa ?? '');
                                if (str_starts_with($waDigits, '0')) {
                                    $waDigits = '62' . substr($waDigits, 1);
                                }
                                $topikLabel = $k->topik ?: 'Konsultasi Umum';
                                $waReplyText = 'Halo ' . $k->nama . ', menanggapi pesan Anda di website Bengkel Mas Das Balai Karya tentang "' . $topikLabel . '". ';
                                $waReplyUrl = $waDigits ? 'https://wa.me/' . $waDigits . '?text=' . rawurlencode($waReplyText) : '';
                                $statusPesan = ($k->status ?? 'baru') === 'dibalas' ? 'dibalas' : 'baru';
                            @endphp
                            <tr data-search-row class="hover:bg-[#FAFAF9] transition-colors">
                                <td class="py-3.5 px-4 sm:px-5 text-center font-mono text-xs text-muted tabular-nums">{{ $index + 1 }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-semibold text-ink">{{ $k->nama }}</div>
                                    @if($waDigits)
                                        <a href="{{ $waReplyUrl }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1 mt-0.5 font-mono text-xs text-brand-ink hover:underline tabular-nums">
                                            <i class="fa-brands fa-whatsapp text-[#15803D]" aria-hidden="true"></i>
                                            <span>{{ $k->no_wa }}</span>
                                        </a>
                                    @else
                                        <span class="text-xs text-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-brand-tint border border-[#FED7AA] text-xs font-medium text-brand-ink">{{ $topikLabel }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-muted leading-relaxed max-w-sm">
                                    <p class="line-clamp-2 break-words">{{ $k->pesan }}</p>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if($hasStatus ?? false)
                                        <form action="{{ route('admin.kontak.status', $k->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    title="Klik untuk ubah status"
                                                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-semibold border transition-colors {{ $statusPesan === 'dibalas' ? 'bg-emerald-50 border-emerald-200 text-emerald-800 hover:bg-emerald-100' : 'bg-brand-tint border-[#FED7AA] text-brand-ink hover:bg-[#FFEDD5]' }}">
                                                <i class="fa-solid {{ $statusPesan === 'dibalas' ? 'fa-check' : 'fa-circle-dot' }} text-[10px]" aria-hidden="true"></i>
                                                <span>{{ $statusPesan === 'dibalas' ? 'Dibalas' : 'Baru' }}</span>
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded border border-line bg-paper text-[11px] font-medium text-graphite">{{ $k->sumber_pengunjung }}</span>
                                    @endif
                                    <div class="font-mono text-[11px] text-muted mt-1 tabular-nums">{{ $k->created_at ? date('d M Y, H:i', strtotime($k->created_at)) : '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 sm:px-5">
                                    <div class="flex items-center justify-center gap-1.5">
                                        @if($waReplyUrl)
                                            <a href="{{ $waReplyUrl }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               aria-label="Balas pesan {{ $k->nama }} via WhatsApp"
                                               title="Balas via WhatsApp"
                                               class="w-9 h-9 rounded-lg border border-emerald-200 bg-emerald-50 text-[#15803D] hover:bg-emerald-100 inline-flex items-center justify-center transition-colors">
                                                <i class="fa-brands fa-whatsapp text-sm" aria-hidden="true"></i>
                                            </a>
                                        @endif
                                        <button type="button"
                                                onclick="openAdminModal('modalBacaPesan{{ $k->id }}')"
                                                aria-label="Baca pesan lengkap dari {{ $k->nama }}"
                                                title="Baca pesan lengkap"
                                                class="w-9 h-9 rounded-lg border border-line bg-white text-graphite hover:border-brand hover:bg-brand-tint hover:text-brand-ink inline-flex items-center justify-center transition-colors">
                                            <i class="fa-regular fa-eye text-xs" aria-hidden="true"></i>
                                        </button>
                                        <button type="button"
                                                onclick="openAdminModal('modalHapusPesan{{ $k->id }}')"
                                                aria-label="Hapus pesan dari {{ $k->nama }}"
                                                title="Hapus pesan"
                                                class="w-9 h-9 rounded-lg border border-line bg-white text-muted hover:border-red-300 hover:bg-red-50 hover:text-red-700 inline-flex items-center justify-center transition-colors">
                                            <i class="fa-solid fa-trash-can text-xs" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center">
                                    <div class="w-12 h-12 rounded-full bg-paper border border-line flex items-center justify-center mx-auto mb-3 text-muted">
                                        <i class="fa-regular fa-comments" aria-hidden="true"></i>
                                    </div>
                                    <p class="font-display font-bold text-ink">Kotak masuk kosong</p>
                                    <p class="text-sm text-muted mt-1">Pesan dari formulir halaman Kontak akan muncul di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                        <tr data-search-empty class="hidden">
                            <td colspan="6" class="py-10 text-center text-sm text-muted">Tidak ada pesan yang cocok dengan pencarian.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3.5 border-t border-line bg-[#FAFAF9] text-xs text-muted tabular-nums">
                Total pesan tersimpan: <strong class="text-ink">{{ count($dataKontak) }}</strong>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @foreach($dataKontak as $k)
        @php
            $waDigits = preg_replace('/\D/', '', $k->no_wa ?? '');
            if (str_starts_with($waDigits, '0')) {
                $waDigits = '62' . substr($waDigits, 1);
            }
            $topikLabel = $k->topik ?: 'Konsultasi Umum';
            $waReplyText = 'Halo ' . $k->nama . ', menanggapi pesan Anda di website Bengkel Mas Das Balai Karya tentang "' . $topikLabel . '". ';
            $waReplyUrl = $waDigits ? 'https://wa.me/' . $waDigits . '?text=' . rawurlencode($waReplyText) : '';
            $statusPesan = ($k->status ?? 'baru') === 'dibalas' ? 'dibalas' : 'baru';
        @endphp

        <div id="modalBacaPesan{{ $k->id }}" class="admin-modal fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/55 backdrop-blur-[1px]" role="dialog" aria-modal="true" aria-labelledby="modalBacaPesanTitle{{ $k->id }}" aria-hidden="true">
            <div class="admin-modal-panel bg-surface border border-line rounded-xl w-full max-w-lg max-h-[90vh] flex flex-col shadow-xl overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-line flex items-start justify-between gap-4 bg-[#FAFAF9] shrink-0">
                    <div class="min-w-0">
                        <h2 id="modalBacaPesanTitle{{ $k->id }}" class="font-display font-bold text-ink text-lg truncate">{{ $k->nama }}</h2>
                        <p class="text-xs text-muted mt-0.5 font-mono tabular-nums">
                            {{ $k->no_wa }} · {{ $k->created_at ? date('d M Y, H:i', strtotime($k->created_at)) : '-' }}
                        </p>
                    </div>
                    <button type="button" onclick="closeAdminModal('modalBacaPesan{{ $k->id }}')" aria-label="Tutup modal" class="w-9 h-9 rounded-lg text-muted hover:bg-paper hover:text-ink flex items-center justify-center transition-colors shrink-0">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="p-5 sm:p-6 space-y-4 overflow-y-auto">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded bg-brand-tint border border-[#FED7AA] text-xs font-medium text-brand-ink">{{ $topikLabel }}</span>
                        @if($hasStatus ?? false)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold border {{ $statusPesan === 'dibalas' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-paper border-line text-graphite' }}">
                                {{ $statusPesan === 'dibalas' ? 'Sudah Dibalas' : 'Baru' }}
                            </span>
                        @endif
                    </div>
                    <div class="rounded-lg bg-paper border border-line p-4 text-sm text-ink leading-relaxed whitespace-pre-line break-words">{{ $k->pesan }}</div>
                </div>
                <div class="px-5 sm:px-6 py-4 border-t border-line bg-[#FAFAF9] flex flex-wrap justify-end gap-2.5 shrink-0">
                    @if($hasStatus ?? false)
                        <form action="{{ route('admin.kontak.status', $k->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="h-10 px-4 rounded-lg border border-line bg-white hover:border-graphite text-ink text-sm font-medium transition-colors">
                                {{ $statusPesan === 'dibalas' ? 'Tandai Baru' : 'Tandai Dibalas' }}
                            </button>
                        </form>
                    @endif
                    @if($waReplyUrl)
                        <a href="{{ $waReplyUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="h-10 px-5 rounded-lg bg-brand hover:bg-brand-hover text-ink text-sm font-bold inline-flex items-center gap-2 transition-colors">
                            <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
                            <span>Balas via WA</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div id="modalHapusPesan{{ $k->id }}" class="admin-modal fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/55 backdrop-blur-[1px]" role="dialog" aria-modal="true" aria-labelledby="modalHapusPesanTitle{{ $k->id }}" aria-hidden="true">
            <div class="admin-modal-panel bg-surface border border-line rounded-xl w-full max-w-sm shadow-xl overflow-hidden">
                <div class="p-6 text-center">
                    <div class="w-12 h-12 rounded-full bg-red-50 border border-red-200 text-red-700 flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-envelope-open-text" aria-hidden="true"></i>
                    </div>
                    <h2 id="modalHapusPesanTitle{{ $k->id }}" class="font-display font-bold text-ink text-lg">Hapus Pesan?</h2>
                    <p class="text-sm text-muted mt-2">
                        Pesan dari <strong class="text-ink">{{ $k->nama }}</strong> akan dihapus permanen.
                    </p>
                </div>
                <div class="px-5 py-4 border-t border-line bg-[#FAFAF9] flex gap-2.5">
                    <button type="button" onclick="closeAdminModal('modalHapusPesan{{ $k->id }}')" class="flex-1 h-10 rounded-lg border border-line bg-white hover:bg-paper text-ink text-sm font-medium transition-colors">Batal</button>
                    <form action="{{ route('admin.kontak.destroy', $k->id) }}" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full h-10 rounded-lg bg-red-700 hover:bg-red-800 text-white text-sm font-semibold transition-colors">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
