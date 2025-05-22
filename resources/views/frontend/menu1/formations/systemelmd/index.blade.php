@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    La formation à eneam
@endsection
{{-- titre de la page dans le lien --}}
@section('top-image')
    <style>
        /* @media (min-width: 768px) {
            .md\:h-96 {
                height: 100vh;
            }
            } */
        .haut {
            background-image: url(' {{ asset('images/img_bolore2.jpg') }} ');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }
    </style>
@endsection

{{-- titre de la page dans le lien --}}
@section('title')
    LMD
@endsection

{{-- liens --}}
@section('links')
@endsection

{{-- styles --}}
@section('styles')
@endsection


{{-- contenu de la page --}}
@section('content')
    <div class="space-y-12 md:space-y-36 mb-36">
        <div class="px-5 md:px-10 lg:px-20">
            <h3 class="text-lg md:text-3xl font-bold text-bleu">Description</h3>
            <div class="text-justify lg:text-lg">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusamus nulla ea eos officiis modi, natus,
                adipisci voluptas laudantium suscipit quae magni veritatis. Provident mollitia illum officia, asperiores
                obcaecati delectus magni!
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusamus nulla ea eos officiis modi, natus,
                adipisci voluptas laudantium suscipit quae magni veritatis. Provident mollitia illum officia, asperiores
                obcaecati delectus magni!
            </div>
        </div>
        <div class="px-5 md:px-10 lg:px-20 grid grid-cols-1 md:grid-cols-2 items-center">
            <div class="md:w-3/4 mb-5 md:mb-0">
                <h3 class="text-lg md:text-3xl font-bold text-green-500">Licence</h3>
                <div class="w-20 h-2 md:h-4  my-2 bg-green-500" data-aos="fade-down" data-aos-duration="3000"> </div>
                <div class="text-justify">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusamus nulla ea eos officiis modi, natus,
                    adipisci voluptas laudantium suscipit quae magni veritatis. Provident mollitia illum officia, asperiores
                    obcaecati delectus magni!
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusamus nulla ea eos officiis modi, natus,
                    adipisci voluptas laudantium suscipit quae magni veritatis. Provident mollitia illum officia, asperiores
                    obcaecati delectus magni!
                </div>
                <div class="my-4 ">
                    <a href="#" class="inline-block px-4 py-4 bg-green-500 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                    data-mdb-ripple="true" data-mdb-ripple-color="light">
                        S'inscrire
                    </a>
                </div>
            </div>
            <div class="bg-green-400">
                <img src="{{ asset('images/img_doc.webp') }}" alt="" class="object-cover object-center relative bottom-4 right-4">
            </div>
        </div>

        <div class="px-5 md:px-10 lg:px-20 grid grid-cols-1 md:grid-cols-2 items-center justify-end">
            <div class="bg-green-500 order-2 md:order-1">
                <img src="{{ asset('images/img_doc.webp') }}" alt="" class="object-cover object-center relative bottom-4 right-4">
            </div>
            <div class="  mb-5 md:mb-0 order-1 md:order-2 flex flex-col justify-end items-end">
                <h3 class="text-lg md:text-3xl font-bold text-green-500">Master</h3>
                <div class="w-20 h-2 md:h-4  my-2 bg-green-500 text-right" data-aos="fade-down" data-aos-duration="3000"> </div>
                <div class="text-justify md:pl-16">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusamus nulla ea eos officiis modi, natus,
                    adipisci voluptas laudantium suscipit quae magni veritatis. Provident mollitia illum officia, asperiores
                    obcaecati delectus magni!
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusamus nulla ea eos officiis modi, natus,
                    adipisci voluptas laudantium suscipit quae magni veritatis. Provident mollitia illum officia, asperiores
                    obcaecati delectus magni!
                </div>
                <div class="my-4 ">
                    <a href="#" class="inline-block px-4 py-4 bg-green-500 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                    data-mdb-ripple="true" data-mdb-ripple-color="light">
                        S'inscrire
                    </a>
                </div>
            </div>

        </div>

        <div class="px-5 md:px-10 lg:px-20 grid grid-cols-1 md:grid-cols-2 items-center">
            <div class="md:w-3/4 mb-5 md:mb-0">
                <h3 class="text-lg md:text-3xl font-bold text-green-500">Doctorat</h3>
                <div class="w-20 h-2 md:h-4  my-2 bg-green-500" data-aos="fade-down" data-aos-duration="3000"> </div>
                <div class="text-justify">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusamus nulla ea eos officiis modi, natus,
                    adipisci voluptas laudantium suscipit quae magni veritatis. Provident mollitia illum officia, asperiores
                    obcaecati delectus magni!
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusamus nulla ea eos officiis modi, natus,
                    adipisci voluptas laudantium suscipit quae magni veritatis. Provident mollitia illum officia, asperiores
                    obcaecati delectus magni!
                </div>
                <div class="my-4 ">
                    <a href="#" class="inline-block px-4 py-4 bg-green-500 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                    data-mdb-ripple="true" data-mdb-ripple-color="light">
                        S'inscrire
                    </a>
                </div>
            </div>
            <div class="bg-green-500">
                <img src="{{ asset('images/img_doc.webp') }}" alt="" class="object-cover object-center relative bottom-4 right-4">
            </div>
        </div>

    </div>
    <div class="flex font-Poppins px-5 md:px-10 lg:px-20 my-5">
            <a href=" {{ route('welcome') }} "
                class="bg-bleu text-white text-center rounded-sm px-6 py-3 transition duration-500 ease select-none hover:bg-blue-600 focus:outline-none focus:shadow-outline">
                Retour
            </a>
        </div>
@endsection

{{-- styles --}}
@section('scripts')
@endsection
