<!-- start page title -->

<div class="mb-10">
    <div class="d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-10" style="margin-bottom: 20px;margin-top:20px">@yield('title')</h4>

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
