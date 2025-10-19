<x-header />

<!-- ekstarkurikuler -->

  <div class="container">
    <h2 class="text-center fw-bold text-primary pt-4">Ekstrakurikuler</h2>
    <div class="row justify-content-center mb-3">
        @foreach ($ekstrakurikulers as $ekstrakurikuler)
        <div class="col-lg-4 px-2 py-2">
          <div class="card text-center shadow  align-items-center py-3" style="width: 18rem; border-radius:30px;">
            <img class="rounded-circle" width="150px" src={{ $ekstrakurikuler->gambar }} alt="">
            <div class="card-body">
              <h5 class="card-title">{{ $ekstrakurikuler->judul }}</h5>
              <hr/>
              <p class="card-text">{{ $ekstrakurikuler->deskripsi }}</p>
            </div>
          </div>
        </div>
        @endforeach
    </div>
  </div>
<!-- tutup ekstarkurikuler -->

<!-- footer -->
<x-footer />
 <script src="./script/bs/bootstrap.min.js"></script>
</body>
</html>