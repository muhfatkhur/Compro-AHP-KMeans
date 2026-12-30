@extends('admin.layout')

@section('title', 'Data Pelanggan')
@section('page_title', 'Data Pelanggan')
@section('page_subtitle', 'Daftar pelanggan yang tercatat di sistem bengkel.')

@section('content')
    <div class="space-y-4">
        <div class="relative w-full sm:max-w-xs">
            <label for="inputCariPelanggan" class="sr-only">Cari pelanggan</label>
            <i class="fa-solid fa-magnifying-glass text-muted text-xs absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true"></i>
            <input id="inputCariPelanggan"
                   type="search"
                   oninput="filterAdminTable('inputCariPelanggan', 'tbodyPelanggan')"
                   placeholder="Cari nama atau nomor WA…"
                   class="w-full h-10 pl-9 pr-3.5 rounded-lg bg-surface border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
        </div>

        <section class="bg-surface border border-line rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#FAFAF9] border-b border-line text-xs font-semibold text-muted">
                            <th class="py-3 px-4 sm:px-5 w-16 text-center whitespace-nowrap">ID</th>
                            <th class="py-3 px-4 min-w-[180px]">Nama Pelanggan</th>
                            <th class="py-3 px-4 whitespace-nowrap">WhatsApp</th>
                            <th class="py-3 px-4 whitespace-nowrap">Demografi</th>
                            <th class="py-3 px-4 text-right whitespace-nowrap">Tercatat</th>
                            <th class="py-3 px-4 sm:px-5 w-24 text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyPelanggan" class="divide-y divide-line text-sm">
                        @forelse($dataPelanggan as $p)
                            @php
                                $waDigits = preg_replace('/\D/', '', $p->no_wa ?? '');
                                if (str_starts_with($waDigits, '0')) {
                                    $waDigits = '62' . substr($waDigits, 1);
                                }
                            @endphp
                            <tr data-search-row class="hover:bg-[#FAFAF9] transition-colors">
                                <td class="py-3.5 px-4 sm:px-5 text-center font-mono text-xs text-muted tabular-nums">#{{ $p->id }}</td>
                                <td class="py-3.5 px-4 font-semibold text-ink whitespace-nowrap">{{ $p->nama_lengkap }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if($waDigits)
                                        <a href="https://wa.me/{{ $waDigits }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-brand-tint border border-[#FED7AA] text-xs font-mono font-medium text-brand-ink hover:underline tabular-nums">
                                            <i class="fa-brands fa-whatsapp text-[#15803D]" aria-hidden="true"></i>
                                            <span>{{ $p->no_wa }}</span>
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-muted whitespace-nowrap tabular-nums">
                                    {{ $p->usia ?? '-' }} thn <span class="mx-1.5 text-line">/</span> {{ $p->jenis_kelamin ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono text-xs text-muted whitespace-nowrap tabular-nums">
                                    {{ $p->created_at ? date('d M Y', strtotime($p->created_at)) : '-' }}
                                </td>
                                <td class="py-3.5 px-4 sm:px-5 text-center">
                                    <button type="button"
                                            onclick="openAdminModal('modalHapus{{ $p->id }}')"
                                            aria-label="Hapus data pelanggan {{ $p->nama_lengkap }}"
                                            class="w-9 h-9 rounded-lg border border-line bg-white text-muted hover:border-red-300 hover:bg-red-50 hover:text-red-700 inline-flex items-center justify-center transition-colors">
                                        <i class="fa-solid fa-trash text-xs" aria-hidden="true"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center">
                                    <div class="w-12 h-12 rounded-full bg-paper border border-line flex items-center justify-center mx-auto mb-3 text-muted">
                                        <i class="fa-regular fa-folder-open" aria-hidden="true"></i>
                                    </div>
                                    <p class="font-display font-bold text-ink">Belum ada data pelanggan</p>
                                    <p class="text-sm text-muted mt-1">Data pelanggan yang masuk akan tampil di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                        <tr data-search-empty class="hidden">
                            <td colspan="6" class="py-10 text-center text-sm text-muted">Tidak ada pelanggan yang cocok dengan pencarian.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3.5 border-t border-line bg-[#FAFAF9] text-xs text-muted tabular-nums">
                Total pelanggan: <strong class="text-ink">{{ count($dataPelanggan) }}</strong>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @foreach($dataPelanggan as $p)
        <div id="modalHapus{{ $p->id }}" class="admin-modal fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/55 backdrop-blur-[1px]" role="dialog" aria-modal="true" aria-labelledby="modalHapusPelangganTitle{{ $p->id }}" aria-hidden="true">
            <div class="admin-modal-panel bg-surface border border-line rounded-xl w-full max-w-sm shadow-xl overflow-hidden">
                <div class="p-6 text-center">
                    <div class="w-12 h-12 rounded-full bg-red-50 border border-red-200 text-red-700 flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                    </div>
                    <h2 id="modalHapusPelangganTitle{{ $p->id }}" class="font-display font-bold text-ink text-lg">Hapus Pelanggan?</h2>
                    <p class="text-sm text-muted mt-2">
                        Data <strong class="text-ink">{{ $p->nama_lengkap }}</strong> akan dihapus permanen dari daftar pelanggan.
                    </p>
                </div>
                <div class="px-5 py-4 border-t border-line bg-[#FAFAF9] flex gap-2.5">
                    <button type="button" onclick="closeAdminModal('modalHapus{{ $p->id }}')" class="flex-1 h-10 rounded-lg border border-line bg-white hover:bg-paper text-ink text-sm font-medium transition-colors">Batal</button>
                    <form action="{{ route('admin.pelanggan.destroy', $p->id) }}" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full h-10 rounded-lg bg-red-700 hover:bg-red-800 text-white text-sm font-semibold transition-colors">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
