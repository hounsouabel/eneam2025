<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-sm-0 font-size-18">{{ $title }}</h4>
                <p class="text-muted mb-0">
                    @yield('action')
                </p>
            </div>
            

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ $route }}">{{ $li_1 }}</a></li>
                    @if(isset($subtitle))
                        <li class="breadcrumb-item active">{{ $subtitle }}</li>
                    @endif
                </ol>
            </div>

        </div>
    </div>
</div>
<!-- end page title -->
