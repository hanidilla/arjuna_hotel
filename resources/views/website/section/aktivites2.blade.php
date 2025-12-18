<section class="ftco-section ftco-wrap-about">
    <div class="container-fluid">
        <div class="row no-gutters justify-content-center pb-5">
            <div class="col-md-7 text-center heading-section ftco-animate">
                {{-- <span class="subheading">Photos</span> --}}
                <h2><span>Aktivites</span></h2>
            </div>
        </div>
        <div class="container">
            <div class="row g-4">
                @foreach ($aktivData as $item => $row)
                    @if ($row->image != null)
                        @php
                            $image = $row->image;
                            $imageData = base64_encode(file_get_contents($image));
                            $src = 'data: ' . mime_content_type($image) . ';base64,' . $imageData;
                        @endphp
                    @else
                        @php
                            $src = '0';
                        @endphp
                    @endif
                    <div class="col-md-6 ftco-animate">
                        <div class="blog-entry align-self-stretch">
                            {{-- <img src="{{ $src }}" class="img-fluid rounded" width="100%" style="max-height: 50%"> --}}
                            <a href="blog-single.html" class="block-20 rounded"
                                style="background-image: url('{{ $src }}');">
                            </a>
                            <div class="text mt-3">
                                <h3 class="heading">
                                    <a
                                        href="https://www.diveconcepts.com/bali/pemuteran-diving-center-menjangan.php">{{ $row->title_content }}</a>
                                </h3>
                                <p></p>
                                <?php echo $row->content; ?>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
</section>
