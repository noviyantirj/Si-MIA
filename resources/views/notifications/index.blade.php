@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<div class="mb-6">
    <p class="text-xs font-extrabold uppercase text-[#0284c7] mb-1">Notifikasi</p>
    <h1 class="text-3xl md:text-5xl uppercase">Notifikasi</h1>
    <p class="text-sm text-[#64748b] mt-2">Kabar terbaru tentang pengajuan peminjamanmu.</p>
</div>

@if($notifications->isEmpty())
    <div class="nb bg-paper shadow-nb p-8 text-center text-sm text-[#64748b]">
        Belum ada notifikasi.
    </div>
@else
    <div class="space-y-3">
        @foreach($notifications as $notification)
            @php
                $data = $notification->data;
                $status = $data['status'] ?? '';
                $approved = $status === 'disetujui';
                $rejected = $status === 'ditolak';
            @endphp

            <a href="{{ $data['url'] ?? route('borrowings.index') }}" class="block nb bg-paper shadow-nb p-4 hover:bg-[#f8fbff] transition-colors">
                <div class="flex items-start gap-3">
                    <span class="w-9 h-9 shrink-0 nb flex items-center justify-center {{ $approved ? 'bg-[#d1fae5] text-[#047857]' : ($rejected ? 'bg-[#fecaca] text-[#b91c1c]' : 'bg-[#e0f2fe] text-[#0284c7]') }}">
                        <span class="iconify" data-icon="{{ $approved ? 'lucide:check-circle-2' : ($rejected ? 'lucide:x-circle' : 'lucide:bell') }}"></span>
                    </span>
                    <div class="min-w-0">
                        <div class="font-extrabold">{{ $data['title'] ?? 'Notifikasi' }}</div>
                        <div class="text-sm text-[#475569] mt-1">{{ $data['message'] ?? '' }}</div>
                        <div class="text-[11px] text-[#94a3b8] mt-2">
                            {{ $notification->created_at->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                        </div>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-6">{{ $notifications->links() }}</div>
@endif
@endsection
