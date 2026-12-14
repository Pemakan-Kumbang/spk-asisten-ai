@if ($hasil['galat'] !== [])
    <div class="warn">
        <b>Perhitungan belum bisa dijalankan.</b>
        <ul>
            @foreach ($hasil['galat'] as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
        @auth
            <p><a href="{{ route('admin.penilaian.edit') }}">Lengkapi data di halaman Penilaian</a></p>
        @endauth
    </div>
@endif
