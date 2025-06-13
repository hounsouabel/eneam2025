<div >
    <div class="haut h-64  md:h-96 z-10 mb-24 md:mb-48">
        <div class=" mb-10 relative">
            <div id="titre1"
                class="mx-5 md:mx-10 lg:mx-20 h-40 md:h-64 bg-bleu flex flex-col md:w-2/5 cursor-pointer justify-center items-center my-12 relative top-40 md:top-64">
                <div  class="titre text-center md:text-left cursor-pointer">
                    <div class="uppercase text-lg lg:text-2xl font-bold text-white border-b-6 border-white p-5 text-center first-letter:text-5xl tracking-widest" data-aos="fade-down" data-aos-duration="3000">
                        @yield('top-title')
                    </div>
                    {{-- <p class="text-white font-bold text-xs border p-2 hidden lg:block mx-2 text-center min-w-min">
                        ENEAM, la meilleure Ecole de gestion et de Managemente du Bénin !
                    </p> --}}
                    <div id="ligne" class="w-20 m-auto h-4 md:mt-6 bg-bleu">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class=" mb-10 md:mb-32"></div>
</div>
<script>
    let ligne = document.getElementById('titre1');
    ligne.addEventListener('mouseover', () => {
        document.getElementById('ligne').className = "w-5/6 m-auto h-4 md:mt-6 bg-white transition-all duration-700 ease-in-out"
    });
    ligne.addEventListener('mouseout', () => {
        document.getElementById('ligne').className = "w-5/6 m-auto h-4 md:mt-6 bg-white transition-all duration-1000 ease-in-out"
    });
</script>
  @yield('top-image')
