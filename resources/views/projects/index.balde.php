@extends('layouts.app')


@section('content')
<div class="container">
<div class="row">
@foreach($projects as $p)
<div class="col-md-4">
<div class="card mb-3">
<div class="card-body">
<h5 class="card-title">{{ $p->title }}</h5>
<p class="card-text">{{ Str::limit($p->summary, 100) }}</p>
<p> Terkumpul: Rp {{ number_format($p->collected_amount) }} / Rp {{ number_format($p->target_amount) }}</p>
<a href="{{ route('projects.show', $p) }}" class="btn btn-success">Donasi & Lihat</a>
</div>
</div>
</div>
@endforeach
</div>
</div>
@endsection

