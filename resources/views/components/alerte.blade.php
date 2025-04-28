@if ($message = Session::get('success'))
    <div class="alert alert-success alert-dismissible alert-label-icon label-arrow shadow fade show" role="alert">
        <i class="ri-check-line label-icon"></i>
        <strong>{!! $message !!}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($message = Session::get('link'))
    <div class="alert alert-warning alert-dismissible alert-label-icon label-arrow shadow fade show" role="alert">
        <i class="ri-notification-2-line label-icon"></i>
        <strong>
            <a download href="{{ $message }}" target="_blank">
                <i class="ri-external-link-line"></i>
                Consulter le fichier de log pour plus d'informations
            </a>
        </strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($message = Session::get('error'))
<div class="alert alert-danger alert-dismissible alert-label-icon label-arrow shadow fade show" role="alert">
    <i class="ri-notification-2-line label-icon"></i>
    <strong>{!! $message !!}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if (!empty($msg))
<div class="alert alert-danger alert-dismissible alert-label-icon label-arrow shadow fade show" role="alert">
    <i class="ri-notification-2-line label-icon"></i>
    <strong>{!! $msg !!}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
