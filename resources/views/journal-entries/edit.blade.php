@extends('layouts.app')

@section('title', 'Edit Jurnal Umum')
@section('breadcrumb', 'Beranda / Akuntansi / Jurnal Umum / Edit')

@section('content')
    <h1 class="text-2xl font-bold text-slate-900 mb-5">Edit {{ $journalEntry->entry_number }}</h1>
    <form method="POST" action="{{ route('jurnal-umum.update', $journalEntry) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('journal-entries._form')
    </form>
@endsection