<x-header />

<!-- berita -->

 <div class="container">
     <h2 class="text-center text-warning fw-bold pt-4">Berita</h2>
    <div class="row justify-content-center">
        @foreach ($beritas as $berita )  
        <div class="col-lg-6 my-3">
            <div class="card bg-warning-subtle">
                <h3 class="px-3 py-3 text-center fw-bold">{{ $berita->judul }}</h3>
                <img class="px-3" style="border-radius: 40px;" src={{  $berita->gambar }} alt="">
                <div class="px-3">
                <p>{{ $berita->isi }}</p> 
                </div>
            </div>
        </div>
        @endforeach
    </div>
 </div>

<!-- tutup berita -->

<!-- footer -->
<x-footer />
</body>
</html>