function renderTable(data) {
    document.getElementById('tableCount').textContent = data.length + ' produk';
    const tbody = document.getElementById('tableBody');

    if (!data.length) {
        tbody.innerHTML = `
            <tr><td colspan="6" class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                Belum ada produk. Klik <strong>Tambah Produk</strong> untuk input.
            </td></tr>`;
        return;
    }

    tbody.innerHTML = data.map(item => `
        <tr>
            <td class="ps-4 text-muted small fw-semibold">#${item.id}</td>
            <td class="fw-semibold text-dark">${esc(item.name)}</td>
            <td class="text-muted small" style="max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                ${esc(item.description || '—')}
            </td>
            <td class="text-success fw-semibold small">Rp ${Number(item.price).toLocaleString('id-ID')}</td>
            <td>
                <span class="badge rounded-pill
                    ${item.stock <= 5 ? 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25'
            : 'bg-success bg-opacity-10 text-success border border-success border-opacity-25'}">
                    <i class="bi bi-${item.stock <= 5 ? 'exclamation-triangle' : 'check-circle'} me-1"></i>
                    ${item.stock} unit
                </span>
            </td>
            <td>
                <div class="d-flex gap-1">
                    <button class="btn btn-sm btn-outline-primary px-2 py-1" onclick="editData(${item.id})">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger px-2 py-1"
                            onclick="confirmDelete(${item.id}, '${esc(item.name)}')">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}