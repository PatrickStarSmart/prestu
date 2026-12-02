{{-- Panduan memasang preset (dipakai di halaman info, detail, dan pembayaran berhasil). --}}
<div class="grid md:grid-cols-2 gap-4">
    <div>
        <h3 class="font-semibold mb-2">{{ __('Lightroom Mobile (file .XMP)') }}</h3>
        <ol class="list-decimal pl-5 space-y-1 text-sm">
            <li>{{ __('Ekstrak file ZIP preset di ponsel.') }}</li>
            <li>{{ __('Buka foto di Lightroom Mobile, lalu pilih panel') }} <strong>Preset</strong>.</li>
            <li>{{ __('Ketuk menu') }} <strong>⋮</strong> {{ __('pada panel Preset, pilih') }} <strong>{{ __('Impor Preset') }}</strong>, {{ __('lalu pilih file') }} <strong>.xmp</strong>.</li>
            <li>{{ __('Pilih preset yang diimpor untuk menerapkannya ke foto Anda.') }}</li>
        </ol>
    </div>
    <div>
        <h3 class="font-semibold mb-2">{{ __('Lightroom Desktop / Classic (file .XMP)') }}</h3>
        <ol class="list-decimal pl-5 space-y-1 text-sm">
            <li>{{ __('Ekstrak file ZIP preset di komputer.') }}</li>
            <li>{{ __('Buka Lightroom, masuk ke modul') }} <strong>Develop</strong> (Lightroom Classic: <strong>Develop</strong>).</li>
            <li>{{ __('Pada panel Presets, klik') }} <strong>+</strong> &gt; <strong>Import Presets</strong>.</li>
            <li>{{ __('Pilih file') }} <strong>.xmp</strong> {{ __('yang ingin diimpor. Preset akan muncul di grup') }} <strong>Preset Studio</strong>.</li>
        </ol>
    </div>
</div>
