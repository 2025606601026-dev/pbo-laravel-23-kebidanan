@extends('layouts.app')
@section('title', $mother->exists ? 'Ubah Data Ibu' : 'Tambah Data Ibu')
@section('heading', 'Data ibu')
@section('content')
<div class="page-heading"><div><h1>{{ $mother->exists ? 'Ubah data ibu' : 'Tambah data ibu' }}</h1><p>Isi informasi dasar untuk mendukung pelayanan yang berkelanjutan.</p></div><a class="button secondary" href="{{ route('mothers.index') }}">← Kembali</a></div>
<form class="panel form-panel" method="POST" action="{{ $mother->exists ? route('mothers.update', $mother) : route('mothers.store') }}">@csrf @if($mother->exists)@method('PUT')@endif
<div class="form-section-title">Informasi pribadi</div><div class="form-grid">
<label class="field wide">Nama lengkap *<input name="name" value="{{ old('name', $mother->name) }}" required maxlength="120" placeholder="Nama sesuai identitas">@error('name')<small class="error">{{ $message }}</small>@enderror</label>
<label class="field">NIK<input name="national_id" value="{{ old('national_id', $mother->national_id) }}" maxlength="32" placeholder="Nomor identitas">@error('national_id')<small class="error">{{ $message }}</small>@enderror</label>
<label class="field">Tanggal lahir<input type="date" name="date_of_birth" value="{{ old('date_of_birth', $mother->date_of_birth?->format('Y-m-d')) }}" max="{{ now()->subDay()->format('Y-m-d') }}">@error('date_of_birth')<small class="error">{{ $message }}</small>@enderror</label>
<label class="field">Nomor telepon<input name="phone" value="{{ old('phone', $mother->phone) }}" maxlength="30" placeholder="08xx xxxx xxxx">@error('phone')<small class="error">{{ $message }}</small>@enderror</label>
<label class="field">Golongan darah<select name="blood_type"><option value="">Belum diketahui</option>@foreach(['A','B','AB','O'] as $blood)<option value="{{ $blood }}" @selected(old('blood_type', $mother->blood_type) === $blood)>{{ $blood }}</option>@endforeach</select>@error('blood_type')<small class="error">{{ $message }}</small>@enderror</label>
<label class="field">Kehamilan ke-*<input type="number" name="gravida" value="{{ old('gravida', $mother->gravida ?? 1) }}" min="1" max="20" required>@error('gravida')<small class="error">{{ $message }}</small>@enderror</label>
<label class="field">Status layanan<select name="status">@foreach(['active'=>'Aktif','follow_up'=>'Tindak lanjut','completed'=>'Selesai'] as $key=>$label)<option value="{{ $key }}" @selected(old('status', $mother->status ?? 'active') === $key)>{{ $label }}</option>@endforeach</select>@error('status')<small class="error">{{ $message }}</small>@enderror</label>
<label class="field wide">Alamat<textarea name="address" rows="3" placeholder="Alamat tempat tinggal">{{ old('address', $mother->address) }}</textarea>@error('address')<small class="error">{{ $message }}</small>@enderror</label></div>
<div class="form-actions"><a class="button secondary" href="{{ route('mothers.index') }}">Batal</a><button class="button primary">Simpan data ibu <span>→</span></button></div></form>
@endsection
