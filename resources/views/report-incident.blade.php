@extends('layouts.app')
@section('title', 'إبلاغ عن حادث سيبراني')

@section('css')
    <link rel="stylesheet" href="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone.css">
    <script src="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone-min.js"></script>
@endsection

@section('content')
    @include('partials.report-page', ['action' => route('reports.store')])
@endsection

@section('js')
    <script src="{{ asset('assets/js/report-form.js') }}"></script>
@endsection
