@extends('layouts.mitra')

@section('title', 'Chat Pembeli')
@section('page-title', 'Chat Pembeli')

@section('content')
<link rel="stylesheet" href="/css/mooya-chat.css">
<p style="font-size:12px;color:#6B7280;margin-bottom:14px">
    Balas pertanyaan pembeli di sini. Jika pembeli menanyakan pesanan tertentu, kartu pesanannya tampil di atas pesan.
</p>
<div id="chatRoot" style="height:calc(100vh - 230px);min-height:460px"></div>

@push('scripts')
    <script src="/js/mooya-chat.js"></script>
    <script>
        MooyaChat.mount({
            root: document.getElementById('chatRoot'),
            token: @json(session('mooya_token')) || sessionStorage.getItem('mooya_token'),
            mode: 'page'
        });
    </script>
@endpush
@endsection
