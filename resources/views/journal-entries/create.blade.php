@extends('layouts.app')

@section('title', 'Tambah Jurnal Umum')
@section('breadcrumb', 'Beranda / Akuntansi / Jurnal Umum / Tambah')

@section('content')
    <h1 class="text-2xl font-bold text-slate-900 mb-5">Tambah Jurnal Umum</h1>
    <form method="POST" action="{{ route('jurnal-umum.store') }}" enctype="multipart/form-data">
        @csrf
        @include('journal-entries._form')
    </form>
@endsection