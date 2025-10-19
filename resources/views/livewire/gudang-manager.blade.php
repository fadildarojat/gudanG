<div style="max-width: 900px; margin: 0 auto; padding: 20px;">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; border-bottom: 3px solid #2c3e50; padding-bottom: 15px; }
        .header h1 { margin: 0; color: #2c3e50; font-size: 26px; }
        .header p { margin: 3px 0 0 0; color: #7f8c8d; font-size: 13px; }
        .btn { padding: 10px 16px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; font-weight: 600; transition: 0.2s; }
        .btn-primary { background: #3498db; color: white; }
        .btn-primary:hover { background: #2980b9; }
        .btn-success { background: #27ae60; color: white; }
        .btn-success:hover { background: #229954; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-warning:hover { background: #d68910; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-danger:hover { background: #c0392b; }
        .btn-secondary { background: #95a5a6; color: white; }
        .btn-secondary:hover { background: #7f8c8d; }
        .success-message { background: #d4edda; color: #155724; padding: 12px 15px; border: 1px solid #c3e6cb; border-radius: 5px; margin-bottom: 20px; }
        .error-message { background: #f8d7da; color: #721c24; padding: 12px 15px; border: 1px solid #f5c6cb; border-radius: 5px; margin-bottom: 20px; }
        .form-card { background: #f8f9fa; padding: 20px; border-left: 4px solid #3498db; border-radius: 5px; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; color: #2c3e50; font-size: 14px; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px 12px; border: 1px solid #bdc3c7; border-radius: 4px; font-size: 14px; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #3498db; background: #ecf0f1; }
        .error-text { color: #e74c3c; font-size: 12px; margin-top: 4px; }
        .form-actions { display: flex; gap: 10px; margin-top: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        thead { background: #2c3e50; color: white; }
        th { padding: 12px; text-align: left; font-weight: 600; font-size: 13px; }
        td { padding: 12px; border-bottom: 1px solid #ecf0f1; }
        tbody tr:hover { background: #f8f9fa; }
        .badge { background: #e3f2fd; color: #1976d2; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 500; }
        .empty-state { text-align: center; padding: 50px 20px; color: #7f8c8d; }
        .empty-state-icon { font-size: 48px; margin-bottom: 10px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-top: 20px; }
        .stat-card { background: #f8f9fa; padding: 15px; border-left: 4px solid #3498db; border-radius: 5px; text-align: center; }
        .stat-card.green { border-left-color: #27ae60; }
        .stat-card.purple { border-left-color: #8e44ad; }
        .stat-label { color: #7f8c8d; font-size: 12px; margin-bottom: 8px; font-weight: 600; text-transform: uppercase; }
        .stat-value { font-size: 28px; font-weight: 700; color: #3498db; }
        .stat-card.green .stat-value { color: #27ae60; }
        .stat-card.purple .stat-value { color: #8e44ad; }
        .action-buttons { display: flex; gap: 6px; }
        .action-buttons button { padding: 6px 11px; font-size: 12px; }
    </style>

    <div class="container">
        <div class="header">
            <div>
                <h1>📦 Manajemen Gudang</h1>
                <p>Kelola dan pantau data gudang dengan mudah</p>
            </div>
            <button wire:click="showCreateForm" class="btn btn-primary">+ Tambah Gudang</button>
        </div>

        @if (session()->has('message'))
            <div class="success-message">
                {{ session('message') }}
            </div>
        @endif

        @if ($showForm)
            <div class="form-card">
                <h2 style="margin-top: 0; color: #2c3e50; font-size: 18px;">
                    {{ $editingId ? '✏️ Edit Gudang' : '➕ Tambah Gudang Baru' }}
                </h2>
                
                <form wire:submit="save">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label>Nama Gudang *</label>
                            <input type="text" wire:model="nama" placeholder="Contoh: Gudang A">
                            @error('nama') <div class="error-text">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label>Lokasi *</label>
                            <input type="text" wire:model="lokasi" placeholder="Contoh: Lantai 2">
                            @error('lokasi') <div class="error-text">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label>Kapasitas *</label>
                            <input type="number" wire:model="kapasitas" placeholder="Contoh: 1000">
                            @error('kapasitas') <div class="error-text">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <input type="text" wire:model="deskripsi" placeholder="Informasi tambahan (opsional)">
                            @error('deskripsi') <div class="error-text">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">
                            {{ $editingId ? '💾 Simpan Perubahan' : '✅ Tambahkan' }}
                        </button>
                        <button type="button" wire:click="resetForm" class="btn btn-secondary">Batal</button>
                    </div>
                </form>
            </div>
        @endif

        @if ($gudangs->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Gudang</th>
                        <th>Lokasi</th>
                        <th style="width: 120px;">Kapasitas</th>
                        <th style="width: 200px;">Deskripsi</th>
                        <th style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($gudangs as $index => $gudang)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $gudang->nama }}</strong></td>
                            <td>{{ $gudang->lokasi }}</td>
                            <td><span class="badge">{{ $gudang->kapasitas }} unit</span></td>
                            <td style="color: #7f8c8d; font-size: 13px;">{{ Str::limit($gudang->deskripsi, 35) ?? '—' }}</td>
                            <td>
                                <div class="action-buttons">
                                    <button wire:click="edit({{ $gudang->id }})" class="btn btn-warning">✏️ Edit</button>
                                    <button wire:click="delete({{ $gudang->id }})" onclick="return confirm('Yakin ingin menghapus?')" class="btn btn-danger">🗑️ Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-label">Total Gudang</div>
                    <div class="stat-value">{{ $gudangs->count() }}</div>
                </div>
                <div class="stat-card green">
                    <div class="stat-label">Total Kapasitas</div>
                    <div class="stat-value">{{ $gudangs->sum('kapasitas') }}</div>
                </div>
                <div class="stat-card purple">
                    <div class="stat-label">Rata-rata</div>
                    <div class="stat-value">{{ round($gudangs->avg('kapasitas'), 0) }}</div>
                </div>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <p>Belum ada gudang. Silakan tambah gudang baru untuk memulai.</p>
            </div>
        @endif
    </div>
</div>
