<meta name="csrf-token" content="{{ csrf_token() }}">

<table>
    @foreach($rute as $r)
    <tr>
        <td>Rute: {{ $r->id_rute }}</td>
        <td>
            <button class="toggle-rute" data-id="{{ $r->id_rute }}" data-status="{{ $r->status_akses_terbuka }}">
                {{ $r->status_akses_terbuka ? 'Jalan Terbuka (Tutup)' : 'Jalan Putus (Buka)' }}
            </button>
        </td>
    </tr>
    @endforeach
</table>

<script>
document.querySelectorAll('.toggle-rute').forEach(button => {
    button.addEventListener('click', function() {
        let ruteId = this.dataset.id;
        
        fetch('{{ route("sar.rute.toggle") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ id_rute: ruteId })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                // Balikkan state tombol di UI
                let currentStatus = this.dataset.status === '1';
                this.dataset.status = currentStatus ? '0' : '1';
                this.innerText = currentStatus ? 'Jalan Putus (Buka)' : 'Jalan Terbuka (Tutup)';
                alert('Status topologi rute berhasil diubah.');
            }
        });
    });
});
</script>