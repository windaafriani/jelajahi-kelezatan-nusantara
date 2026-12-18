@extends('layouts.admin')
@section('title', 'Pesan Masuk')
@section('content')
<section class="main">
<div class="pesan-page">
    <div class="pesan-header">
        <div>
            <span class="pesan-label">INBOX ADMIN</span>
            <h1>Pesan Masuk</h1>
            <p>Kelola pesan yang dikirim oleh pengunjung website Tasty Food.</p>
        </div>
        <div class="pesan-total">
            <div class="total-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <div>
                <span>Total Pesan</span>
                <strong>{{ $pesan->total() }}</strong>
            </div>
        </div>
    </div>
    <div class="pesan-card">
        <div class="pesan-card-top">
            <div>
                <h3>Daftar Pesan</h3>
                <span>Pesan yang masuk dari halaman kontak</span>
            </div>
            <div class="pesan-count">{{ $pesan->count() }} pesan</div>
        </div>
        <div class="table-wrapper">
            <table class="pesan-table">
                <thead>
                    <tr>
                        <th class="no-column">No</th>
                        <th>Pengirim</th>
                        <th>Subjek</th>
                        <th>Pesan</th>
                        <th>Tanggal</th>
                        <th class="aksi-column">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesan as $item)
                    <tr>
                        <td class="no-column">{{ $pesan->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="pengirim">
                                <div class="avatar">{{ strtoupper(substr($item->nama, 0, 1)) }}</div>
                                <div class="pengirim-info">
                                    <strong>{{ $item->nama }}</strong>
                                    <span>{{ $item->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="subjek">{{ $item->subjek }}</span>
                        </td>
                        <td>
                            <div class="pesan-preview">{{ \Illuminate\Support\Str::limit($item->pesan, 65) }}</div>
                        </td>
                        <td>
                            <div class="tanggal">
                                <strong>{{ $item->created_at->format('d M Y') }}</strong>
                                <span>{{ $item->created_at->format('H:i') }}</span>
                            </div>
                        </td>
                        <td class="aksi-column">
                            <button type="button" class="btn-lihat" onclick="lihatPesan('{{ addslashes($item->nama) }}','{{ addslashes($item->email) }}','{{ addslashes($item->subjek) }}',`{{ addslashes($item->pesan) }}`,'{{ $item->created_at->format('d F Y, H:i') }}')">
                                <i class="fas fa-eye"></i>
                                Lihat
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-pesan">
                                <div class="empty-icon">
                                    <i class="fas fa-envelope-open"></i>
                                </div>
                                <h3>Belum Ada Pesan</h3>
                                <p>Belum ada pesan yang dikirim oleh pengunjung.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pesan->hasPages())
        <div class="pesan-pagination">
            {{ $pesan->links() }}
        </div>
        @endif
    </div>
</div>
<div class="pesan-modal" id="pesanModal">
    <div class="modal-overlay" onclick="tutupPesan()"></div>
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">
                <div class="modal-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div>
                    <span>DETAIL PESAN</span>
                    <h2>Pesan Masuk</h2>
                </div>
            </div>
            <button type="button" class="modal-close" onclick="tutupPesan()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="detail-pengirim">
                <div class="detail-avatar" id="modalAvatar">W</div>
                <div>
                    <strong id="modalNama">Winda</strong>
                    <span id="modalEmail">email@gmail.com</span>
                </div>
            </div>
            <div class="detail-grid">
                <div class="detail-item">
                    <label>Subjek</label>
                    <p id="modalSubjek">Pertanyaan Produk</p>
                </div>
                <div class="detail-item">
                    <label>Dikirim</label>
                    <p id="modalTanggal">15 September 2026, 10:20</p>
                </div>
            </div>
            <div class="detail-message">
                <label>Isi Pesan</label>
                <div class="message-content" id="modalPesan">Isi pesan akan muncul di sini.</div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-tutup" onclick="tutupPesan()">Tutup</button>
        </div>
    </div>
</div>
<script>
function lihatPesan(nama, email, subjek, pesan, tanggal) {
    document.getElementById('modalNama').textContent = nama;
    document.getElementById('modalEmail').textContent = email;
    document.getElementById('modalSubjek').textContent = subjek;
    document.getElementById('modalPesan').textContent = pesan;
    document.getElementById('modalTanggal').textContent = tanggal;
    document.getElementById('modalAvatar').textContent = nama.charAt(0).toUpperCase();
    document.getElementById('pesanModal').classList.add('show');
    document.body.classList.add('modal-open');
}
function tutupPesan() {
    document.getElementById('pesanModal').classList.remove('show');
    document.body.classList.remove('modal-open');
}
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        tutupPesan();
    }
});
</script>
</section>
@endsection