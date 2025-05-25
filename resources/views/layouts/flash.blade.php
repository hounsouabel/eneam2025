
    @if (session()->has('success'))
        <div id="successAlert" class="alert alert-success alert-dismissible alert-label-icon label-arrow shadow fade show" role="alert">
            <i class="ri-check-double-line label-icon"></i><strong>{{ session()->get('success') }} </strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('info'))
        <div class="alert alert-info alert-dismissible shadow-lg fade show" role="alert">
            <span class="fw-semi-bold">{{ session()->get('info') }}</span> 
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('warning'))
        <div class="alert alert-warning alert-dismissible shadow-lg fade show" role="alert">
            <span class="fw-semi-bold">{{ session()->get('warning') }}</span> 
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible shadow-lg fade show" role="alert">
            <span class="fw-semi-bold">{{ session()->get('error') }}</span> 
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('notification'))
        <div class="alert alert-soft-primary alert-dismissible shadow-lg fade show" role="alert">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                    <img class="avatar avatar-xl" src="{{ asset('assets/svg/illustrations/oc-megaphone.svg') }}"
                         alt="Image Description" data-hs-theme-appearance="default">
                </div>

                <div class="flex-grow-1 ms-3">
                    <p class="mb-0">{!! session()->get('notification') !!}
                    </p>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="margin-top: 30px"></button>
        </div>
    @endif

    @if (session('success') || session('info') || session('warning') || session('error'))
        <script>
             //setTimeout(function() {
                //$('.flash .alert').fadeOut(20000);
             //}, 5000);
        </script>
    @endif
