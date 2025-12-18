<section class="ftco-section ftco-menu bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5 pb-3">
            <div class="col-md-7 heading-section text-center ftco-animate">
                <span class="subheading">Sudi Resto Menu</span>
                <h2>Our Specialties</h2>
            </div>
        </div>
        <div class="row">
            @foreach ($restoData as $item => $row)
                <div class="col-lg-6 col-xl-6 d-flex">

                    @if ($row->image != null)
                        @php
                            $image = $row->image;
                            $imageData = base64_encode(file_get_contents($image));
                            $src = 'data: ' . mime_content_type($image) . ';base64,' . $imageData;
                        @endphp
                    @else
                        @php
                            $src = 'Null';
                        @endphp
                    @endif

                    <div class="pricing-entry rounded d-flex ftco-animate">
                        <div class="img" style="background-image: url('{{ $src }}')"></div>
                        {{-- <img src="{{ $src }}" alt="{{ $src }}"> --}}
                        <div class="desc p-4">
                            <div class="d-md-flex text align-items-start">
                                <h3><span>{{ $row->title_content }}</span></h3>
                            </div>
                            <div class="d-block">
                                <p></p>
                                <?php echo $row->content; ?>
                            </div>
                        </div>
                    </div>

                </div>
            @endforeach
</section>
