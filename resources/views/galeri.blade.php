<x-header />

<!-- galeri -->
<div class="bg-warning-subtle">
    <div class="container">
        <h2 class="text-center text-warning fw-bold pt-4">Galeri</h2>
        <div class="row justify-content-center">
                    @foreach ($galeris as $galeri )
                    <div class="col-3 my-4">
                        <div class="card bg-warning shadow">     
                            <div class="card-body">
                                <img width="100%" src={{  $galeri->gambar }} alt="">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
<!-- tutup galeri -->

<!-- footer -->
<x-footer />
 <script src="./script/bs/bootstrap.min.js"></script>
</body>
</html>