<!DOCTYPE html>
<html lang="en">

<head>
    {{-- Swiper Js --}}
    {{-- <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" /> --}}
    <style>
        .swiper-slide {
            text-align: center;
            font-size: 18px;
            background: #fff;

            /* Center slide text vertically */
            display: -webkit-box;
            display: -ms-flexbox;
            display: -webkit-flex;
            display: flex;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            -webkit-justify-content: center;
            justify-content: center;
            -webkit-box-align: center;
            -ms-flex-align: center;
            -webkit-align-items: center;
            align-items: center;
        }
    </style>
</head>

<body>
    {{-- <div class=" text-center">
        <h2 class="text-xs sm:text-sm md:text-lg lg:text-3xl font-Montserrat uppercase font-bold text-green_cbrs">Partenaires du cbrsi</h2>
        <div class="h-2 bg-bleugouv"></div>
    </div> --}}
    <!-- Swiper -->
    <div class="md:pb-10 px-5 md:px-10 lg:px-20">
        <div class="flex items-center mb-8">
            <div class="w-2 h-16 mr-2 bg-bleu_jaune " data-aos="fade-right" data-aos-duration="3000"> </div>
            <h3 class=" text-lg md:text-3xl font-bold text-bleu"> Partenaires </h3>
        </div>
        <div class="swiper mySwiper mb-10 w-auto sm:h-52">
            <div class="swiper-wrapper !h-20 sm:!h-40">
                <div class="swiper-slide px-5 !sm:h-24 sm:w-20  shadow-xl object-contain object-center"> <a href="#"><img
                            src=" {{ asset('images/partenaires/logo_mesrs.png') }} " alt=""
                            class="!sm:h-24 sm:w-20  object-contain object-center  hover:scale-125 transition duration-300 ease-in-out"></a></div>
                <div class="swiper-slide px-5 shadow-xl"> <a href="#"><img
                            src=" {{ asset('images/partenaires/logo_uac.png') }} " alt=""
                            class="!sm:h-24 sm:w-20  object-contain object-center "></a> </div>
                <div class="swiper-slide px-5 shadow-xl"> <a href="#"><img
                            src=" {{ asset('images/partenaires/logo_eneam.png') }} " alt=""
                            class="!sm:h-24 sm:w-20  object-contain object-center "></a> </div>
                <div class="swiper-slide px-5 shadow-xl"> <a href="#"><img
                            src=" {{ asset('images/partenaires/logo_uemoa.png') }} " alt=""
                            class="!sm:h-24 sm:w-20  object-contain object-center "></a> </div>
                <div class="swiper-slide px-5 shadow-xl"> <a href="#"><img
                            src=" {{ asset('images/partenaires/logo_oecca.png') }} " alt=""
                            class="!sm:h-24 sm:w-20  object-contain object-center "></a> </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
    {{-- Swipper (css & js) --}}
    <link rel="stylesheet" href="{{ asset('css/swiper-bundle.min.css') }}">
    <script src="{{ asset('js/swiper-bundle.min.js') }}"></script>

    <script>
        const swiper = new Swiper(".swiper", {
            slidesPerView: [3],
            spaceBetween: 10,
            loop: true,
            autoplay: {
                delay: 2000,
            },
            breakpoints: {
                480: {
                    slidesPerView: 5,
                    spaceBetween: 30
                },
            }
        });
    </script>
</body>

</html>
