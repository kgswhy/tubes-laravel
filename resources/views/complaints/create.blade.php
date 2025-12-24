@extends('layouts.app')

@section('title', 'Buat Pengaduan Baru')
@section('page-title', 'Buat Pengaduan Baru')

@section('content')

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-plus-circle me-2"></i>Form Pengaduan Baru
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('complaints.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Judul Pengaduan <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" required>
                @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="facility_id" class="form-label">Fasilitas <span class="text-danger">*</span></label>
                <select class="form-select @error('facility_id') is-invalid @enderror" id="facility_id" name="facility_id" required>
                    <option value="">Pilih Fasilitas</option>
                    @foreach($facilities as $facility)
                    <option value="{{ $facility->id }}" {{ old('facility_id') == $facility->id ? 'selected' : '' }}>
                        {{ $facility->facility_name }} ({{ $facility->category->category_name ?? '-' }})
                    </option>
                    @endforeach
                </select>
                @error('facility_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="location" class="form-label">Lokasi Kampus <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location') }}" placeholder="Contoh: Gedung A, Lantai 2, Ruang 201" required>
                @error('location')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="province" class="form-label">Provinsi</label>
                    <select class="form-select" id="province" name="province">
                        <option value="">Pilih Provinsi</option>
                        @foreach($provinces as $province)
                        <option value="{{ $province['name'] }}" data-id="{{ $province['id'] }}">{{ $province['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="city" class="form-label">Kota/Kabupaten</label>
                    <select class="form-select" id="city" name="city">
                        <option value="">Pilih Kota/Kabupaten</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="district" class="form-label">Kecamatan</label>
                    <select class="form-select" id="district" name="district">
                        <option value="">Pilih Kecamatan</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi Kerusakan <span class="text-danger">*</span></label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="photo" class="form-label">Foto Kerusakan</label>
                <input type="file" class="form-control @error('photo') is-invalid @enderror" id="photo" name="photo" accept="image/*">
                @error('photo')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
            </div>

            <div class="action-buttons mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Submit Pengaduan
                </button>
                <a href="{{ route('complaints.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-2"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#province').change(function() {
        const provinceId = $(this).find('option:selected').data('id');
        $('#city').html('<option value="">Loading...</option>');
        $('#district').html('<option value="">Pilih Kecamatan</option>');
        
        if (provinceId) {
            $.get(`/api/wilayah/regencies/${provinceId}`, function(data) {
                let options = '<option value="">Pilih Kota/Kabupaten</option>';
                data.forEach(function(regency) {
                    options += `<option value="${regency.name}" data-id="${regency.id}">${regency.name}</option>`;
                });
                $('#city').html(options);
            });
        }
    });

    $('#city').change(function() {
        const regencyId = $(this).find('option:selected').data('id');
        $('#district').html('<option value="">Loading...</option>');
        
        if (regencyId) {
            $.get(`/api/wilayah/districts/${regencyId}`, function(data) {
                let options = '<option value="">Pilih Kecamatan</option>';
                data.forEach(function(district) {
                    options += `<option value="${district.name}">${district.name}</option>`;
                });
                $('#district').html(options);
            });
        }
    });
});
</script>
@endpush

