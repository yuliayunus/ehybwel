<h2>{{ $praktikum->judul }}</h2>

<div style="display: flex; gap: 12px; margin: 12px 0;">
    <a href="{{ $praktikum->colab_url }}" target="_blank">
        🔥 Buka Google Colab
    </a>

    <a href="{{ route('lab.index') }}"
       style="background-color: #f97316; color: white; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-weight: 600;">
        🐍 Buka Lab Python Live
    </a>
</div>

<form method="POST" action="">
    @csrf
    <label>Link Colab hasil pekerjaan</label>
    <input type="url" name="colab_url_copy" required>

    <button>Kumpulkan Praktikum</button>
</form>