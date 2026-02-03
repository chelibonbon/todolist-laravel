@extends('FrontEnd.layout.headfoot')

@section('content')

@php $userLevel = auth()->check() ? auth()->user()->level : null; @endphp

<div class="container mt-5">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">To do list</h5>
      <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addTugasModal">Tambah Tugas</button>
    </div>

    <div class="table-responsive text-nowrap">
      <table class="table table-hover">
        <thead><tr><th>Selesai</th><th>ID</th><th>Nama Tugas</th><th>Prioritas</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody id="tugasTableBody">
          @forelse ($tugas as $data)
            <tr id="row-{{ $data->id }}">
              <td><form><input type="checkbox" onchange="toggleStatus({{ $data->id }}, this)" {{ $data->status === 'selesai' ? 'checked' : '' }}></form></td>
              <td>{{ $data->id }}</td>
              <td class="{{ $data->status === 'selesai' ? 'text-decoration-line-through text-muted' : '' }}">{{ $data->nama_tugas }}</td>
              <td>{{ ucfirst($data->prioritas) }}</td>
              <td>{{ $data->tanggal ?? '-' }}</td>
              <td><span class="badge {{ $data->status === 'selesai' ? 'bg-success' : 'bg-warning' }}">{{ $data->status }}</span></td>
              <td>
                <div class="dropdown">
                  <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="ri-more-2-line"></i></button>
                  <ul class="dropdown-menu">
                    <li><button class="dropdown-item edit-tugas-btn" data-bs-toggle="modal" data-bs-target="#editTugasModal" data-id="{{ $data->id }}" data-nama="{{ $data->nama_tugas }}" data-prioritas="{{ $data->prioritas }}" data-tanggal="{{ $data->tanggal }}" data-status="{{ $data->status }}"><i class="ri-pencil-line me-1"></i> Edit</button></li>
                    <li><button class="dropdown-item text-danger" onclick="deleteTugas({{ $data->id }})"><i class="ri-delete-bin-6-line me-1"></i> Hapus</button></li>
                  </ul>
                </div>
              </td>
            </tr>
          @empty
            <tr id="noTugasRow"><td colspan="7" class="text-center text-danger">Tidak ada tugas todo list.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="card-footer py-2">
      <div class="d-flex justify-content-center">
        <div class="pagination-sm">
          {{ $tugas->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
      </div>
    </div>
  </div>
</div>

@if($userLevel == 1)
<div class="container mt-5">
  <div class="card">
    <div class="card-header"><h5 class="mb-0">Tugas Terhapus</h5></div>
    <div class="table-responsive text-nowrap">
      <table class="table table-hover">
        <thead><tr><th>ID</th><th>Nama Tugas</th><th>Prioritas</th><th>Status</th><th>Deleted At</th><th>Aksi</th></tr></thead>
        <tbody id="deletedTugasTableBody">
          @forelse ($deletedTugas as $dt)
            <tr id="deleted-row-{{ $dt->id }}">
              <td>{{ $dt->id }}</td><td>{{ $dt->nama_tugas }}</td><td>{{ $dt->prioritas }}</td><td>{{ $dt->status }}</td><td>{{ $dt->deleted_at }}</td>
              <td><button class="btn btn-sm btn-success" onclick="restoreTugas({{ $dt->id }})">Restore</button></td>
            </tr>
          @empty
            <tr id="noDeletedTugasRow"><td colspan="6" class="text-center text-muted">Tidak ada tugas terhapus.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer py-2">
      <div class="d-flex justify-content-center">
        <div class="pagination-sm">
          {{ $deletedTugas->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
      </div>
    </div>
  </div>
</div>
@endif

<div class="modal fade" id="addTugasModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="addForm" class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Tambah Tugas</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-3"><label>Nama Tugas</label><input type="text" name="nama_tugas" class="form-control" required></div>
        <div class="mb-3"><label>Prioritas</label><select name="prioritas" class="form-control" required><option value="rendah">Rendah</option><option value="sedang">Sedang</option><option value="tinggi">Tinggi</option></select></div>
        <div class="mb-3"><label>Tanggal</label><input type="date" name="tanggal" class="form-control"></div>
      </div>
      <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
    </form>
  </div>
</div>

<div class="modal fade" id="editTugasModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="editForm" class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Edit Tugas</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-3"><label>Nama Tugas</label><input type="text" id="editNamaTugas" name="nama_tugas" class="form-control" required></div>
        <div class="mb-3"><label>Prioritas</label><select id="editPrioritas" name="prioritas" class="form-control" required><option value="rendah">Rendah</option><option value="sedang">Sedang</option><option value="tinggi">Tinggi</option></select></div>
        <div class="mb-3"><label>Tanggal</label><input type="date" id="editTanggal" name="tanggal" class="form-control"></div>
        <div class="mb-3"><label>Status</label><select id="editStatus" name="status" class="form-control"><option value="belum selesai">Belum Selesai</option><option value="selesai">Selesai</option></select></div>
      </div>
      <div class="modal-footer"><button class="btn btn-primary">Update</button></div>
    </form>
  </div>
</div>

<script>
const csrf = document.querySelector('meta[name="csrf-token"]').content;
function ajax(url, method = 'POST', data = null, forceAjax = false) {
  const opts = {
    method,
    headers: {
      'X-CSRF-TOKEN': csrf,
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest'
    }
  };

  if (data) {
    if (data instanceof FormData) {
      opts.body = data;
    } else {
      opts.headers['Content-Type'] = 'application/json';
      opts.body = JSON.stringify(data);
    }
  }

  return fetch(url, opts).then(r => r.json());
}


document.addEventListener('click', function (e) {
  const btn = e.target.closest('.edit-tugas-btn');
  if (!btn) return;

  const form = document.getElementById('editForm');
  form.action = `/tugas/${btn.dataset.id}`;

  document.getElementById('editNamaTugas').value = btn.dataset.nama;
  document.getElementById('editPrioritas').value = btn.dataset.prioritas;
  document.getElementById('editTanggal').value = btn.dataset.tanggal || '';
  document.getElementById('editStatus').value = btn.dataset.status;
});


let submitting = false;
document.getElementById('addForm').addEventListener('submit', e => {
  e.preventDefault(); if (submitting) return; submitting = true;
  const fd = new FormData(e.target);
  ajax("{{ route('tugas.store') }}", 'POST', fd).then(res => {
    if (res.success && res.tugas) {
      document.getElementById('noTugasRow')?.remove();
      const tbody = document.getElementById('tugasTableBody');
      const row = document.createElement('tr'); row.id = `row-${res.tugas.id}`;
      row.innerHTML = `<td><input type="checkbox" onchange="toggleStatus(${res.tugas.id}, this)" ${res.tugas.status === 'selesai' ? 'checked' : ''}></td><td>${res.tugas.id}</td><td class="${res.tugas.status === 'selesai' ? 'text-decoration-line-through text-muted' : ''}">${res.tugas.nama_tugas}</td><td>${ucfirst(res.tugas.prioritas)}</td><td>${formatDate(res.tugas.tanggal)}</td>
<td><span class="badge ${res.tugas.status === 'selesai' ? 'bg-success' : 'bg-warning'}">${res.tugas.status}</span></td><td><div class="dropdown"><button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="ri-more-2-line"></i></button><ul class="dropdown-menu"><li><button class="dropdown-item edit-tugas-btn" data-bs-toggle="modal" data-bs-target="#editTugasModal" data-id="${res.tugas.id}" data-nama="${res.tugas.nama_tugas}" data-prioritas="${res.tugas.prioritas}" data-tanggal="${res.tugas.tanggal}" data-status="${res.tugas.status}"><i class="ri-pencil-line me-1"></i> Edit</button></li><li><button class="dropdown-item text-danger" onclick="deleteTugas(${res.tugas.id})"><i class="ri-delete-bin-6-line me-1"></i> Hapus</button></li></ul></div></td>`;
      tbody.prepend(row); // ✅ put at top
      bootstrap.Modal.getInstance(document.getElementById('addTugasModal')).hide(); e.target.reset();
    } else {
      const errors = res.errors ? Object.values(res.errors).join(', ') : 'Unknown error';
      alert('Add failed: ' + errors);
    }
  }).finally(() => submitting = false);

});

document.getElementById('editForm').addEventListener('submit', e => {
  e.preventDefault(); if (submitting) return; submitting = true;
  const fd = new FormData(e.target); fd.append('_method', 'PUT');
  ajax(e.target.action, 'POST', fd, true).then(res => {
    if (res.success && res.tugas) {
      const row = document.getElementById(`row-${res.tugas.id}`);
      row.cells[2].textContent = res.tugas.nama_tugas; row.cells[2].className = res.tugas.status === 'selesai' ? 'text-decoration-line-through text-muted' : '';
      row.cells[3].textContent = ucfirst(res.tugas.prioritas); row.cells[4].textContent = formatDate(res.tugas.tanggal) || '-';
      const badge = row.querySelector('.badge'); badge.textContent = res.tugas.status; badge.className = 'badge ' + (res.tugas.status === 'selesai' ? 'bg-success' : 'bg-warning');
      row.querySelector('input[type="checkbox"]').checked = res.tugas.status === 'selesai';
      const btn = row.querySelector('.edit-tugas-btn'); Object.assign(btn.dataset, { nama: res.tugas.nama_tugas, prioritas: res.tugas.prioritas, tanggal: res.tugas.tanggal, status: res.tugas.status });
      bootstrap.Modal.getInstance(document.getElementById('editTugasModal')).hide();
    } else {
      const errors = res.errors ? Object.values(res.errors).join(', ') : 'Unknown error';
      alert('Edit failed: ' + errors);
    }
  }).finally(() => submitting = false);
});
function toggleStatus(id, el) {
  const row = el.closest('tr');
  const badge = row.querySelector('.badge');

  // ⚡ instant UI
  badge.textContent = el.checked ? 'selesai' : 'belum selesai';
  badge.className = 'badge ' + (el.checked ? 'bg-success' : 'bg-warning');
  row.cells[2].className = el.checked ? 'text-decoration-line-through text-muted' : '';

  // server sync
  ajax(`/tugas/${id}/toggle-status`, 'PATCH');
}

function deleteTugas(id) {
  if (!confirm('Yakin?')) return;

  document.getElementById(`row-${id}`)?.remove(); // ⚡ instant

  ajax(`/tugas/${id}`, 'DELETE');
}

function restoreTugas(id) { ajax(`/tugas/${id}/restore`, 'POST').then(res => { if (res.success) { document.getElementById(`deleted-row-${id}`)?.remove(); const tbody = document.getElementById('deletedTugasTableBody'); if (!tbody.children.length || tbody.children[0].id === 'noDeletedTugasRow') tbody.innerHTML = '<tr id="noDeletedTugasRow"><td colspan="6" class="text-center text-muted">Tidak ada tugas terhapus.</td></tr>'; } }); }
function ucfirst(str) { return str.charAt(0).toUpperCase() + str.slice(1); }

function formatDate(date) {
  if (!date) return '-';
  return date.split('T')[0];
}

</script>

@endsection