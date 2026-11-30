<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold leading-tight text-stone-900">Lembar telaah rancangan</h1>
                <p class="mt-1 text-sm text-stone-600">Penilaian ahli atau teman sejawat terhadap prototipe.</p>
            </div>
            <a href="{{ route('guru.dashboard') }}" class="inline-flex items-center justify-center rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-50">Beranda</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-4xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="rounded-xl border border-brand-300 bg-brand-50 p-4 text-sm text-stone-800" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-rose-300 bg-rose-50 p-4 text-sm text-rose-950" role="alert">
                <p class="font-semibold">Periksa isian:</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('guru.reviews.store') }}" class="space-y-5">
            @csrf
            <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <label for="reviewer_type" class="mb-2 block text-sm font-semibold text-stone-800">Peran penelaah</label>
                <select id="reviewer_type" name="reviewer_type" required class="block w-full rounded-xl border-stone-300 bg-white text-stone-900 shadow-sm focus:border-brand-700 focus:ring-brand-700">
                    <option value="">Pilih peran</option>
                    @foreach ($types as $value => $label)
                        <option value="{{ $value }}" @selected(old('reviewer_type') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </section>

            @foreach ($aspects as $number => $aspect)
                <fieldset class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                    <legend class="px-1 text-sm font-semibold leading-6 text-stone-900">{{ $number }}. {{ $aspect }}</legend>
                    <div class="mt-3 grid gap-2 sm:grid-cols-3">
                        @foreach ($choices as $value => $label)
                            <label for="r-{{ $number }}-{{ $value }}" class="flex cursor-pointer items-center gap-3 rounded-xl border border-stone-300 p-3 text-sm text-stone-800">
                                <input id="r-{{ $number }}-{{ $value }}" type="radio" name="ratings[{{ $number }}]" value="{{ $value }}" required @checked(old('ratings.'.$number) === $value) class="border-stone-400 text-brand-700 focus:ring-brand-700">
                                <span>{{ $value }} — {{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach

            <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <label for="suggestion" class="block text-sm font-semibold text-stone-800">Saran revisi (opsional)</label>
                <textarea id="suggestion" name="suggestion" rows="4" maxlength="3000" class="mt-2 block w-full rounded-xl border-stone-300 shadow-sm focus:border-brand-700 focus:ring-brand-700">{{ old('suggestion') }}</textarea>
            </section>

            <button type="submit" class="rounded-xl bg-brand-700 px-5 py-3 text-sm font-semibold text-white hover:bg-brand-800 focus:outline-none focus:ring-2 focus:ring-brand-700 focus:ring-offset-2">Simpan telaah</button>
        </form>

        <section class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
            <div class="border-b border-stone-200 bg-stone-50 px-6 py-4"><h2 class="font-bold text-stone-900">Riwayat telaah</h2></div>
            @forelse ($reviews as $review)
                <article class="border-b border-stone-100 p-6 last:border-b-0">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <p class="text-sm font-semibold text-stone-900">{{ $types[$review->reviewer_type] ?? $review->reviewer_type }}
                            <span class="font-normal text-stone-600">· {{ $review->created_at->translatedFormat('d F Y') }}</span></p>
                        @if ((int) $review->reviewer_id === (int) Auth::id())
                            <form method="POST" action="{{ route('guru.reviews.destroy', $review) }}" onsubmit="return confirm('Hapus telaah ini?')">
                                @csrf @method('DELETE')
                                <button class="text-sm font-semibold text-rose-900 hover:underline">Hapus</button>
                            </form>
                        @endif
                    </div>
                    <p class="mt-2 text-sm text-stone-700">
                        @foreach ($review->ratings as $n => $v){{ $n }}:{{ $v }}@if (! $loop->last) · @endif @endforeach
                    </p>
                    @if ($review->suggestion)
                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-stone-700">{{ $review->suggestion }}</p>
                    @endif
                </article>
            @empty
                <p class="p-6 text-sm text-stone-600">Belum ada telaah.</p>
            @endforelse
        </section>
        {{ $reviews->links() }}
    </div>
</x-app-layout>