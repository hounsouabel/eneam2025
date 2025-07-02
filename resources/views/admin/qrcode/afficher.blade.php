@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('content')
    <div class="card mt-4">
        <div class="card-header">QR Code valide du {{ $start }} au {{ $end }}</div>
        <div class="card-body text-center">
            <img src="{{ $qrCodePath }}" alt="QR Code" class="img-fluid">
            <div class="mt-3">
                <a href="{{ route('qrCode.telecharger', $filename) }}" class="btn btn-success">
                    📥 Télécharger QR Code
                </a>
            </div>
        </div>
    </div>
@endsection
