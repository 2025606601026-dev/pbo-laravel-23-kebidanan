@extends('layouts.app')
@section('title', 'Data Ibu')
@section('heading', 'Data ibu')
@section('content')
<div class="page-heading"><div><h1>Data Ibu</h1><p>Kelola informasi ibu yang terdaftar dalam pelayanan.</p></div><a class="button primary" href="{{ route('mothers.create') }}">＋ Tambah data ibu</a></div>
<section class="panel table-panel"><form class="search-form" method="GET"><span>⌕</span><input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, NIK, atau nomor telepon"><button class="button secondary">Cari</button>@if($search)<a class="clear-link" href="{{ route('mothers.index') }}">Hapus filter</a>@endif</form>
<div class="table-wrap"><table><thead><tr><th>NAMA IBU</th><th>NIK</th><th>TELEPON</th><th>KEHAMILAN</th><th>STATUS</th><th></th></tr></thead><tbody>
@forelse($mothers as $mother)<tr><td><a class="person-link" href="{{ route('mothers.show', $mother) }}"><span class="avatar soft">{{ strtoupper(substr($mother->name, 0, 1)) }}</span><strong>{{ $mother->name }}</strong></a></td><td>{{ $mother->national_id ?: '—' }}</td><td>{{ $mother->phone ?: '—' }}</td><td>Kehamilan ke-{{ $mother->gravida }}</td><td><span class="badge {{ $mother->status }}">{{ ['active' => 'Aktif', 'completed' => 'Selesai', 'follow_up' => 'Tindak lanjut'][$mother->status] }}</span></td><td class="actions"><a href="{{ route('mothers.edit', $mother) }}">Ubah</a>@if(auth()->user()->role === 'admin')<form method="POST" action="{{ route('mothers.destroy', $mother) }}" onsubmit="return confirm('Hapus data ibu ini beserta catatan terkait?')">@csrf @method('DELETE')<button>Hapus</button></form>@endif</td></tr>
@empty<tr><td colspan="6"><div class="empty-state"><strong>Belum ada data ibu</strong><p>Tambahkan data ibu untuk mulai mencatat pelayanan.</p></div></td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $mothers->links() }}</div></section>
@endsection
