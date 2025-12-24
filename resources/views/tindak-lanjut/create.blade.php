@extends('layouts.app')

@section('title', 'Tambah Tindak Lanjut')
@section('page-title', 'Tambah Tindak Lanjut')

@section('content')

@if($complaint)
<div class="alert alert-info">
    <strong>Pengaduan:</strong> {{ $complaint->title }} (ID: {{ $complaint->id }})
</div>
@endif

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('tindak-lanjut.store') }}">
            @csrf
            @if($complaint)
            <input type="hidden" name="complaint_id" value="{{ $complaint->id }}">
            @else
            <div class="mb-2">
                <label for="complaint_id" class="form-label">Pengaduan <span class="text-danger">*</span></label>
                <select class="form-select @error('complaint_id') is-invalid @enderror" id="complaint_id" name="complaint_id" required>
                    <option value="">Pilih Pengaduan</option>
                    <!-- Options will be loaded dynamically -->
                </select>
                @error('complaint_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            @endif

            <div class="mb-2">
                <label for="petugas_id" class="form-label">Petugas <span class="text-danger">*</span></label>
                <select class="form-select @error('petugas_id') is-invalid @enderror" id="petugas_id" name="petugas_id" required>
                    <option value="">Pilih Petugas</option>
                    @foreach($petugas as $p)
                    <option value="{{ $p->id }}" {{ old('petugas_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->name }} ({{ $p->role }})
                    </option>
                    @endforeach
                </select>
                @error('petugas_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-2">
                <label for="catatan_penanganan" class="form-label">Catatan Penanganan <span class="text-danger">*</span></label>
                <textarea class="form-control @error('catatan_penanganan') is-invalid @enderror" id="catatan_penanganan" name="catatan_penanganan" rows="5" required>{{ old('catatan_penanganan') }}</textarea>
                @error('catatan_penanganan')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-2">
                <label for="status_akhir" class="form-label">Status Akhir <span class="text-danger">*</span></label>
                <select class="form-select @error('status_akhir') is-invalid @enderror" id="status_akhir" name="status_akhir" required>
                    <option value="Pending" {{ old('status_akhir') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="In Progress" {{ old('status_akhir') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="Completed" {{ old('status_akhir') == 'Completed' ? 'selected' : '' }}>Completed</option>
                    <option value="Rejected" {{ old('status_akhir') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                @error('status_akhir')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="action-buttons mt-3">
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                @if($complaint)
                <a href="{{ route('monitoring.show', $complaint) }}" class="btn btn-secondary btn-sm">Batal</a>
                @else
                <a href="{{ route('tindak-lanjut.index') }}" class="btn btn-secondary btn-sm">Batal</a>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection

