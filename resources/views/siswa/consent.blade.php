<x-guest-layout>
    <h1 class="text-xl font-bold text-stone-900">Sebelum mulai</h1>
    <p class="mt-3 text-sm leading-6 text-stone-700">Learning Adventure adalah prototipe pendamping belajar yang sedang diuji. Pastikan kamu memahami hal berikut:</p>

    <ul class="mt-3 list-disc space-y-2 pl-5 text-sm leading-6 text-stone-700">
        <li>{{ $disclaimer }}</li>
        <li>Partisipasimu bersifat sukarela. Kamu boleh berhenti kapan saja.</li>
        <li>Data yang disimpan: progres misi, jawaban tantangan, dan refleksi. Tidak ada peringkat atau perbandingan antar siswa.</li>
        <li>{{ $privacyNotice }}</li>
        <li>Angket respons disimpan tanpa nama, email, atau ID akun.</li>
    </ul>

    <form method="POST" action="{{ route('siswa.consent.store') }}" class="mt-5 space-y-4">
        @csrf
        <label for="agree" class="flex items-start gap-3 rounded-xl border border-stone-300 p-4">
            <input id="agree" name="agree" type="checkbox" value="1" required class="mt-1 rounded border-stone-400 text-brand-700 focus:ring-brand-700">
            <span class="text-sm leading-6 text-stone-800">Saya sudah membaca dan bersedia ikut mencoba Learning Adventure. Untuk siswa di bawah umur, izin orang tua/wali sudah diperoleh melalui sekolah.</span>
        </label>
        <x-input-error :messages="$errors->get('agree')" />

        <div class="flex gap-3">
            <button type="submit" class="rounded-xl bg-brand-700 px-5 py-3 text-sm font-semibold text-white hover:bg-brand-800 focus:outline-none focus:ring-2 focus:ring-brand-700 focus:ring-offset-2">Setuju dan lanjut</button>
            <button type="submit" form="logout-form" class="rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 hover:bg-stone-50">Keluar</button>
        </div>
    </form>
    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
</x-guest-layout>