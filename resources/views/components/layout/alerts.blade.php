@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0" style="background-color: #e6f4ea; color: var(--success); border-radius: var(--rounded-lg);" role="alert">
        <strong>Berhasil!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0" style="background-color: #fce8eb; color: var(--critical); border-radius: var(--rounded-lg);" role="alert">
        <strong>Gagal!</strong> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
