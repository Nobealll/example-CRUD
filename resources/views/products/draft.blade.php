<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Produk - PKKM</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body>
    <!-- ── MAIN CONTENT ── -->
    <div class="main-content">

        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-title">
                <i class="bi bi-box-seam text-primary me-2"></i>Manajemen Produk
            </div>
        </div>

        <!-- Content -->
        <div class="content-area">

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb" style="font-size:0.8rem">
                    <li class="breadcrumb-item"><a href="/"
                            class="text-decoration-none text-primary">Dashboard</a></li>
                    <li class="breadcrumb-item active text-muted">Products</li>
                </ol>
            </nav>

            <!-- Stat Cards -->
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon blue"><i class="bi bi-box-seam"></i></div>
                        <div>
                            <div class="stat-label">Total Produk</div>
                            <div class="stat-value" id="statTotal">—</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="bi bi-cash-stack"></i></div>
                        <div>
                            <div class="stat-label">Total Nilai Stok</div>
                            <div class="stat-value" id="statValue">—</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon orange"><i class="bi bi-archive"></i></div>
                        <div>
                            <div class="stat-label">Total Unit Stok</div>
                            <div class="stat-value" id="statUnits">—</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon red"><i class="bi bi-exclamation-triangle"></i></div>
                        <div>
                            <div class="stat-label">Stok Menipis</div>
                            <div class="stat-value" id="statLow">—</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="table-card">
                <div class="table-card-header">
                    <div class="table-card-title">
                        <i class="bi bi-table me-1 text-primary"></i> Daftar Produk
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="search-box">
                            <i class="bi bi-search"></i>
                            <input type="text" class="form-control form-control-sm" id="searchInput"
                                placeholder="Cari produk..." oninput="filterTable()">
                        </div>
                        <button class="btn btn-primary btn-sm d-flex align-items-center gap-1" onclick="openModal()">
                            <i class="bi bi-plus-lg"></i> Tambah
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width:60px">ID</th>
                                <th>Nama Produk</th>
                                <th>Deskripsi</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th style="width:90px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="bi bi-hourglass-split"></i>
                                        <p>Memuat data...</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="px-3 py-2 border-top d-flex justify-content-between align-items-center"
                    style="background:#f8fafc;font-size:0.78rem;color:#64748b">
                    <span id="tableInfo">Menampilkan semua data</span>
                    <span id="tableCount" class="badge bg-light text-secondary border">0 produk</span>
                </div>
            </div>

        </div>
    </div>


    <!-- ── MODAL TAMBAH / EDIT ── -->
    <div class="modal fade" id="productModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">
                        <i class="bi bi-plus-circle text-primary me-2"></i>Tambah Produk
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <input type="hidden" id="productId">

                    <div class="mb-3">
                        <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" id="fieldName" class="form-control"
                            placeholder="Contoh: Laptop ASUS Vivobook">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea id="fieldDesc" class="form-control" rows="2" placeholder="Deskripsi singkat produk (opsional)"></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">Rp</span>
                                <input type="number" id="fieldPrice" class="form-control" placeholder="50000">
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Stok <span class="text-danger">*</span></label>
                            <div class="input-group input-group-sm">
                                <input type="number" id="fieldStock" class="form-control" placeholder="10">
                                <span class="input-group-text">unit</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top" style="background:#f8fafc">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary btn-sm d-flex align-items-center gap-1"
                        onclick="submitForm()">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ── MODAL KONFIRMASI HAPUS ── -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header" style="background:#fef2f2;border-color:#fecaca">
                    <h5 class="modal-title text-danger">
                        <i class="bi bi-trash me-2"></i>Hapus Produk
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-3">
                    <i class="bi bi-exclamation-circle text-warning" style="font-size:2.5rem"></i>
                    <p class="mt-2 mb-0" style="font-size:0.9rem">
                        Yakin ingin menghapus produk ini?<br>
                        <strong id="deleteProductName" class="text-danger"></strong>
                    </p>
                    <p class="text-muted mt-1" style="font-size:0.78rem">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer justify-content-center border-top">
                    <button class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-danger btn-sm" id="confirmDeleteBtn">
                        <i class="bi bi-trash me-1"></i>Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="mainToast" class="toast align-items-center shadow" role="alert">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2" id="toastBody"></div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const apiUrl = '/api/products';
        let allData = [];
        let deleteTargetId = null;

        const productModal = new bootstrap.Modal(document.getElementById('productModal'));
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        const toastEl = document.getElementById('mainToast');
        const bsToast = new bootstrap.Toast(toastEl, {
            delay: 3000
        });

        async function loadData() {
            try {
                const res = await fetch(apiUrl);
                allData = await res.json();
                renderTable(allData);
                updateStats(allData);
            } catch (e) {
                showToast('Gagal memuat data. Pastikan server berjalan.', 'danger');
            }
        }

        function renderTable(data) {
            const tbody = document.getElementById('tableBody');
            document.getElementById('tableCount').textContent = data.length + ' produk';

            if (!data.length) {
                tbody.innerHTML = `
            <tr><td colspan="6">
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>Belum ada produk. Klik <strong>Tambah</strong> untuk mulai.</p>
                </div>
            </td></tr>`;
                return;
            }

            tbody.innerHTML = data.map(item => `
        <tr>
            <td class="product-id">#${item.id}</td>
            <td class="product-name">${escHtml(item.name)}</td>
            <td style="color:#6b7280;font-size:0.83rem;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                ${escHtml(item.description || '—')}
            </td>
            <td class="product-price">Rp ${Number(item.price).toLocaleString('id-ID')}</td>
            <td>
                <span class="${item.stock <= 5 ? 'badge-stock-low' : 'badge-stock-ok'}">
                    <i class="bi bi-${item.stock <= 5 ? 'exclamation-triangle' : 'check-circle'} me-1"></i>${item.stock} unit
                </span>
            </td>
            <td>
                <div class="d-flex gap-1">
                    <button class="btn btn-action edit" title="Edit" onclick="editData(${item.id})">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-action delete" title="Hapus"
                            onclick="confirmDelete(${item.id}, '${escHtml(item.name)}')">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
        }

        function updateStats(data) {
            document.getElementById('statTotal').textContent = data.length;

            const totalVal = data.reduce((s, i) => s + (Number(i.price) * Number(i.stock)), 0);
            document.getElementById('statValue').textContent = 'Rp ' + totalVal.toLocaleString('id-ID');

            const totalUnit = data.reduce((s, i) => s + Number(i.stock), 0);
            document.getElementById('statUnits').textContent = totalUnit;
            document.getElementById('statLow').textContent = data.filter(i => i.stock <= 5).length;
        }

        function filterTable() {
            const q = document.getElementById('searchInput').value.toLowerCase();
            const filtered = allData.filter(i =>
                i.name.toLowerCase().includes(q) ||
                (i.description || '').toLowerCase().includes(q)
            );
            document.getElementById('tableInfo').textContent =
                q ? `Menampilkan ${filtered.length} dari ${allData.length} produk` : 'Menampilkan semua data';
            renderTable(filtered);
        }

        function openModal() {
            document.getElementById('productId').value = '';
            document.getElementById('fieldName').value = '';
            document.getElementById('fieldDesc').value = '';
            document.getElementById('fieldPrice').value = '';
            document.getElementById('fieldStock').value = '';
            document.getElementById('modalTitle').innerHTML =
                '<i class="bi bi-plus-circle text-primary me-2"></i>Tambah Produk';
            productModal.show();
        }

        async function editData(id) {
            try {
                const res = await fetch(`${apiUrl}/${id}`);
                const item = await res.json();
                document.getElementById('productId').value = item.id;
                document.getElementById('fieldName').value = item.name;
                document.getElementById('fieldDesc').value = item.description || '';
                document.getElementById('fieldPrice').value = item.price;
                document.getElementById('fieldStock').value = item.stock;
                document.getElementById('modalTitle').innerHTML =
                    '<i class="bi bi-pencil text-warning me-2"></i>Edit Produk';
                productModal.show();
            } catch {
                showToast('Gagal memuat data produk.', 'danger');
            }
        }

        async function submitForm() {
            const id = document.getElementById('productId').value;
            const name = document.getElementById('fieldName').value.trim();
            const desc = document.getElementById('fieldDesc').value.trim();
            const price = document.getElementById('fieldPrice').value;
            const stock = document.getElementById('fieldStock').value;

            if (!name || !price || !stock) {
                showToast('Nama, harga, dan stok wajib diisi!', 'danger');
                return;
            }

            try {
                const res = await fetch(id ? `${apiUrl}/${id}` : apiUrl, {
                    method: id ? 'PUT' : 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({
                        name,
                        description: desc,
                        price,
                        stock
                    })
                });
                if (!res.ok) throw new Error((await res.json()).message || 'Error');
                productModal.hide();
                showToast(id ? 'Data berhasil diubah!' : 'Produk berhasil ditambahkan!', 'success');
                loadData();
            } catch (e) {
                showToast('Gagal menyimpan: ' + e.message, 'danger');
            }
        }

        function confirmDelete(id, name) {
            deleteTargetId = id;
            document.getElementById('deleteProductName').textContent = name;
            deleteModal.show();
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', async () => {
            if (!deleteTargetId) return;
            try {
                await fetch(`${apiUrl}/${deleteTargetId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    }
                });
                deleteModal.hide();
                showToast('Produk berhasil dihapus!', 'success');
                deleteTargetId = null;
                loadData();
            } catch {
                showToast('Gagal menghapus data.', 'danger');
            }
        });

        function showToast(msg, type = 'success') {
            const icon = type === 'success' ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger';
            document.getElementById('toastBody').innerHTML = `<i class="bi ${icon}"></i> ${msg}`;
            toastEl.className = `toast align-items-center shadow border border-${type}`;
            bsToast.show();
        }

        function escHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;')
                .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        loadData();
    </script>
</body>

</html>
