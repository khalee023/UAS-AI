<!DOCTYPE html>
<html lang="id">
<head>
    <title>Panel Operasional Tim SAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-switch .form-check-input { width: 3em; height: 1.5em; cursor: pointer; }
        .toast-container { position: fixed; bottom: 20px; right: 20px; z-index: 1055; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-warning">
    <div class="container">
        <a class="navbar-brand text-dark fw-bold" href="#">Logistik Bencana | Komando Tim SAR</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf<button class="btn btn-sm btn-dark" type="submit">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Kendali Topologi Rute (Real-Time)</h5>
            <span class="badge bg-danger">Akses Kritis</span>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID Rute</th>
                        <th>Koneksi (Asal -> Tujuan)</th>
                        <th>Jenis Jalan</th>
                        <th>Status Akses (Toggle)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rute as $r)
                    <tr>
                        <td><strong>#{{ $r->id_rute }}</strong></td>
                        <td>Node {{ $r->id_asal }} ➔ Node {{ $r->id_tujuan }}</td>
                        <td>{{ $r->jenis_jalan }}</td>
                        <td>
                            <div class="form-check form-switch">
                                <input class="form-check-input toggle-rute" type="checkbox" 
                                    data-id="{{ $r->id_rute }}" 
                                    {{ $r->status_akses_terbuka ? 'checked' : '' }}>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="toast-container">
    <div id="statusToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage">Status diubah.</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.toggle-rute').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const ruteId = this.getAttribute('data-id');
            const isChecked = this.checked ? 1 : 0;
            
            // Tembakan AJAX murni ke Controller Laravel
            fetch("{{ route('sar.rute.toggle') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    id_rute: ruteId,
                    status_akses: isChecked
                })
            })
            .then(response => response.json())
            .then(data => {
                const toastEl = document.getElementById('statusToast');
                const toastMsg = document.getElementById('toastMessage');
                const toast = new bootstrap.Toast(toastEl);
                
                toastMsg.textContent = data.message;
                
                if(data.success) {
                    toastEl.classList.replace('bg-danger', 'bg-success');
                    if(!isChecked) toastEl.classList.replace('bg-success', 'bg-danger'); // Merah jika diputus
                } else {
                    toastEl.classList.replace('bg-success', 'bg-danger');
                    this.checked = !isChecked; // Kembalikan posisi toggle jika gagal
                }
                
                toast.show();
            })
            .catch(error => {
                console.error("Error:", error);
                this.checked = !isChecked; // Revert UI
                alert("Koneksi terputus. Gagal mengupdate graf rute.");
            });
        });
    });
</script>
</body>
</html>