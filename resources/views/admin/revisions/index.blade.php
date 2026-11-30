<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold leading-tight text-stone-900">Log temuan dan revisi</h1>
                <p class="mt-1 text-sm text-stone-600">Catat temuan uji dan perbaikan yang dilakukan.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-50">Beranda</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="rounded-xl border border-brand-300 bg-brand-50 p-4 text-sm text-stone-800" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-rose-300 bg-rose-50 p-4 text-sm text-rose-950" role="alert">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.revisions.store') }}" class="grid gap-4 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm md:grid-cols-2">
            @csrf
            <div>
                <label for="category" class="mb-2 block text-sm font-semibold text-stone-800">Kategori</label>
                <select id="category" name="category" required class="block w-full rounded-xl border-stone-300 focus:border-brand-700 focus:ring-brand-700">
                    @foreach ($categories as $v => $l)<option value="{{ $v }}" @selected(old('category') === $v)>{{ $l }}</option>@endforeach
                </select>
            </div>
            <div>
                <label for="status" class="mb-2 block text-sm font-semibold text-stone-800">Status</label>
                <select id="status" name="status" required class="block w-full rounded-xl border-stone-300 focus:border-brand-700 focus:ring-brand-700">
                    @foreach ($statuses as $s)<option value="{{ $s }}" @selected(old('status', 'menunggu') === $s)>{{ ucfirst($s) }}</option>@endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label for="finding" class="mb-2 block text-sm font-semibold text-stone-800">Temuan</label>
                <textarea id="finding" name="finding" rows="3" maxlength="3000" required class="block w-full rounded-xl border-stone-300 focus:border-brand-700 focus:ring-brand-700">{{ old('finding') }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label for="revision" class="mb-2 block text-sm font-semibold text-stone-800">Revisi yang dilakukan (opsional)</label>
                <textarea id="revision" name="revision" rows="3" maxlength="3000" class="block w-full rounded-xl border-stone-300 focus:border-brand-700 focus:ring-brand-700">{{ old('revision') }}</textarea>
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="rounded-xl bg-brand-700 px-5 py-3 text-sm font-semibold text-white hover:bg-brand-800">Catat temuan</button>
            </div>
        </form>

        <section class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
            <div class="border-b border-stone-200 bg-stone-50 px-6 py-4"><h2 class="font-bold text-stone-900">Riwayat</h2></div>
            @forelse ($logs as $log)
                <article class="border-b border-stone-100 p-6 last:border-b-0">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <p class="text-sm font-semibold text-stone-900">{{ $categories[$log->category] ?? $log->category }}
                            <span class="font-normal text-stone-600">· {{ $log->created_at->translatedFormat('d F Y') }}</span></p>
                        <x-status-badge :status="$log->status" />
                    </div>
                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-stone-800">{{ $log->finding }}</p>

                    <form method="POST" action="{{ route('admin.revisions.update', $log) }}" class="mt-4 grid gap-3 sm:grid-cols-[1fr_auto_auto] sm:items-end">
                        @csrf @method('PUT')
                        <div>
                            <label for="rev-{{ $log->id }}" class="mb-1 block text-xs font-semibold text-stone-700">Revisi</label>
                            <input id="rev-{{ $log->id }}" name="revision" type="text" maxlength="3000" value="{{ $log->revision }}" class="block w-full rounded-xl border-stone-300 text-sm focus:border-brand-700 focus:ring-brand-700">
                        </div>
                        <select name="status" aria-label="Status" class="rounded-xl border-stone-300 text-sm focus:border-brand-700 focus:ring-brand-700">
                            @foreach ($statuses as $s)<option value="{{ $s }}" @selected($log->status === $s)>{{ ucfirst($s) }}</option>@endforeach
                        </select>
                        <button class="rounded-xl border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50">Simpan</button>
                    </form>
                    <form method="POST" action="{{ route('admin.revisions.destroy', $log) }}" class="mt-2" onsubmit="return confirm('Hapus log ini?')">
                        @csrf @method('DELETE')
                        <button class="text-sm font-semibold text-rose-900 hover:underline">Hapus</button>
                    </form>
                </article>
            @empty
                <p class="p-6 text-sm text-stone-600">Belum ada log.</p>
            @endforelse
        </section>
        {{ $logs->links() }}
    </div>
</x-app-layout>
