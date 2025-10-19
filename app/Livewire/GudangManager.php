<?php

namespace App\Livewire;

use App\Models\Gudang;
use Livewire\Component;

class GudangManager extends Component
{
    public $gudangs = [];
    public $nama = '';
    public $lokasi = '';
    public $kapasitas = '';
    public $deskripsi = '';
    public $editingId = null;
    public $showForm = false;

    public function mount()
    {
        $this->loadGudangs();
    }

    public function loadGudangs()
    {
        $this->gudangs = Gudang::all();
    }

    public function showCreateForm()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate([
            'nama' => 'required|string|max:100',
            'lokasi' => 'required|string|max:100',
            'kapasitas' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string|max:500',
        ]);

        if ($this->editingId) {
            $gudang = Gudang::find($this->editingId);
            $gudang->update([
                'nama' => $this->nama,
                'lokasi' => $this->lokasi,
                'kapasitas' => $this->kapasitas,
                'deskripsi' => $this->deskripsi,
            ]);
            session()->flash('message', '✅ Gudang berhasil diperbarui!');
        } else {
            Gudang::create([
                'nama' => $this->nama,
                'lokasi' => $this->lokasi,
                'kapasitas' => $this->kapasitas,
                'deskripsi' => $this->deskripsi,
            ]);
            session()->flash('message', '✅ Gudang berhasil ditambahkan!');
        }

        $this->resetForm();
        $this->loadGudangs();
    }

    public function edit($id)
    {
        $gudang = Gudang::find($id);
        $this->editingId = $id;
        $this->nama = $gudang->nama;
        $this->lokasi = $gudang->lokasi;
        $this->kapasitas = $gudang->kapasitas;
        $this->deskripsi = $gudang->deskripsi;
        $this->showForm = true;
    }

    public function delete($id)
    {
        Gudang::find($id)->delete();
        session()->flash('message', '✅ Gudang berhasil dihapus!');
        $this->loadGudangs();
    }

    public function resetForm()
    {
        $this->nama = '';
        $this->lokasi = '';
        $this->kapasitas = '';
        $this->deskripsi = '';
        $this->editingId = null;
        $this->showForm = false;
    }

    public function render()
    {
        return view('livewire.gudang-manager')->layout('layouts.app');
    }
}
