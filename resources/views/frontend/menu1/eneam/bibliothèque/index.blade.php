@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    Bibliothèque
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
        background-image: url(' {{ asset('images/img_bibliothèque.webp') }} ');
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
    }
</style>
@endsection

{{-- titre de la page dans le lien --}}
@section('title')
    Bibliothèque
@endsection

{{-- liens --}}
@section('links')
@endsection

{{-- styles --}}
@section('styles')
@endsection


{{-- contenu de la page --}}
@section('content')
<div class="px-5 md:px-10 lg:px-20 my-10">
    <div class="grid grid-cols-3 lg:grid-cols-3 gap-5 md:gap-10 mb-10">
        <div id="shiva" class=" text-bleu rounded-lg md:mx-5">
            <div class="flex items-center">
                <span class="count font-bold md:text-9xl text-bleu">400</span> <span
                    class="font-bold md:text-5xl">+</span>
            </div>
            <h2 class="md:text-xl  font-bold">Mémoires de licences</h2>
        </div>
        <div id="shiva" class=" text-bleu rounded-lg md:mx-5">
            <div class="flex items-center">
                <span class="count font-bold md:text-9xl text-bleu">200</span> <span
                    class="font-bold md:text-5xl">+</span>
            </div>
            <h2 class="md:text-xl  font-bold">Mémoires de Master</h2>
        </div>
        <div id="shiva" class=" text-bleu rounded-lg md:mx-5">
            <div class="flex items-center">
                <span class="count font-bold md:text-9xl text-bleu">2000</span> <span
                    class="font-bold md:text-5xl">+</span>
            </div>
            <h2 class="md:text-xl  font-bold">Ressources documentaires</h2>
        </div>
    </div>
    <div class="flex flex-col lg:flex-row space-y-10 md:space-y-0" data-aos="fade-up" data-aos-duration="3000">
        <div class="lg:w-1/3 flex   flex-col justify-center items-center lg:mx-4 space-y-4">
            <img src="{{ asset('images/img_doc.webp') }}" alt="" class=" w-64 h-64 rounded-full object-cover object-center">
            <p class="text-center text-base">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Quos quo, ea placeat fugit ullam aperiam sint ipsum dolor ipsa, fugiat amet sapiente enim! Rerum optio qui obcaecati quas repellendus facilis!
            </p>
            <div class="my-2 ">
                <a href=" " class="inline-block px-4 py-4 bg-bleu text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                data-mdb-ripple="true" data-mdb-ripple-color="light">
                   Prendre un rendez-vous
                </a>
            </div>
        </div>
        <div class="lg:w-1/3 flex flex-col justify-center items-center lg:mx-4 space-y-4">
            <img src="{{ asset('images/img_alumni.jpg') }}" alt="" class=" w-64 h-64 rounded-full object-cover object-center">
            <p class="text-center">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Quos quo, ea placeat fugit ullam aperiam sint ipsum dolor ipsa, fugiat amet sapiente enim! Rerum optio qui obcaecati quas repellendus facilis!
            </p>
            <div class="my-2 ">
                <a href=" " class="inline-block px-4 py-4 bg-bleu text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                data-mdb-ripple="true" data-mdb-ripple-color="light">
                   Prendre un rendez-vous
                </a>
            </div>
        </div>
        <div class="lg:w-1/3 flex flex-col justify-center items-center lg:mx-4 space-y-4">
            <img src="{{ asset('images/img_docteur.jpg') }}" alt="" class=" w-64 h-64 rounded-full object-cover object-center">
            <p class="text-center">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Quos quo, ea placeat fugit ullam aperiam sint ipsum dolor ipsa, fugiat amet sapiente enim! Rerum optio qui obcaecati quas repellendus facilis!
            </p>
            <div class="my-2 ">
                <a href=" " class="inline-block px-4 py-4 bg-bleu text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                data-mdb-ripple="true" data-mdb-ripple-color="light">
                   Prendre un rendez-vous
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- styles --}}
@section('scripts')
@endsection
