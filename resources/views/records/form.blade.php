@extends('layouts.app')
@section('title', ($record ? 'Ubah ' : 'Tambah ') . $definition['title'])
@section('heading', $definition['title'])
@section('content')
<div class="page-heading"><div><h1>{{ $record ? 'Ubah' : 'Tambah' }} {{ strtolower($definition['title']) }}</h1><p>Lengkapi informasi pelayanan dengan teliti.</p></div><a class="button secondary" href="{{ $record ? route('records.show', [$type, $record->id]) : route('records.index', $type) }}">← Kembali</a></div>
<form class="panel form-panel" method="POST" action="{{ $record ? route('records.update', [$type, $record->id]) : route('records.store', $type) }}">@csrf @if($record)@method('PUT')@endif
<div class="form-section-title">Informasi pelayanan</div><div class="form-grid"><label class="field wide">Nama ibu *<select name="mother_id" required><option value="">Pilih ibu</option>@foreach($mothers as $mother)<option value="{{ $mother->id }}" @selected((string)old('mother_id', $record?->mother_id ?? $selectedMother) === (string)$mother->id)>{{ $mother->name }}{{ $mother->national_id ? ' · '.$mother->national_id : '' }}</option>@endforeach</select>@error('mother_id')<small class="error">{{ $message }}</small>@enderror</label>
@foreach($definition['fields'] as $key => $field)
@php $raw = old($key, $record?->{$key} ?? ''); $value = $raw instanceof \DateTimeInterface ? $raw->format($field['type'] === 'datetime-local' ? 'Y-m-d\\TH:i' : 'Y-m-d') : $raw; @endphp
<label class="field {{ $field['type'] === 'textarea' ? 'wide' : '' }}">{{ $field['label'] }} @if(in_array('required', $field['rules'], true))*@endif
@if($field['type'] === 'textarea')<textarea name="{{ $key }}" rows="3">{{ $value }}</textarea>@elseif($field['type'] === 'select')<select name="{{ $key }}">@foreach($field['options'] as $option => $label)<option value="{{ $option }}" @selected((string)$value === (string)$option)>{{ $label }}</option>@endforeach</select>@else<input type="{{ $field['type'] }}" name="{{ $key }}" value="{{ $value }}" @if(isset($field['step']))step="{{ $field['step'] }}"@endif>@endif
@error($key)<small class="error">{{ $message }}</small>@enderror</label>
@endforeach</div><div class="form-actions"><a class="button secondary" href="{{ $record ? route('records.show', [$type, $record->id]) : route('records.index', $type) }}">Batal</a><button class="button primary">Simpan catatan <span>→</span></button></div></form>
@endsection
