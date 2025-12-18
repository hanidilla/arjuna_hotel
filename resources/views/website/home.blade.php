@extends('website.layouts.main')
@section('content')
    <div class="hero">
        <section class="home-slider owl-carousel">
            @foreach ($homeData as $item => $row)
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
                <div class="slider-item" class="img" style="background-image: url('{{ $src }}')">
                    <div class="overlay"></div>
                    <div class="container">
                        <div class="row no-gutters slider-text align-items-center justify-content-end">
                            <div class="col-md-6 ftco-animate">
                                <div class="text">
                                    <h2>More than a Homestay... an experience</h2>
                                    <h1 class="mb-3">Homestay for the whole family, all year round.</h1>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>
    </div>

    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center mb-5 pb-3">
                <div class="col-md-7 heading-section text-center ftco-animate">
                    <span class="subheading">Welcome Sudi Homestay</span>
                    {{-- <h2 class="mb-4">You'll Never Want To Leave</h2> --}}
                </div>
            </div>
        </div>
    </section>

    @include('website.section.aktivites')

    @include('website.section.room')

    @include('website.section.restoran')

    @include('website.section.aktivites2')

    <section class="instagram">
        <div class="container-fluid">
            <div class="row no-gutters justify-content-center pb-5">
                <div class="col-md-7 text-center heading-section ftco-animate">
                    <span class="subheading">Photos</span>
                    <h2><span>Instagram</span></h2>
                </div>
            </div>
            <div class="row no-gutters">
                <div class="col-sm-12 col-md ftco-animate">
                    <a href="website/images/insta-1.jpg" class="insta-img image-popup"
                        style="background-image: url(website/images/insta-1.jpg);">
                        <div class="icon d-flex justify-content-center">
                            <span class="icon-instagram align-self-center"></span>
                        </div>
                    </a>
                </div>
                <div class="col-sm-12 col-md ftco-animate">
                    <a href="website/images/insta-2.jpg" class="insta-img image-popup"
                        style="background-image: url(website/images/insta-2.jpg);">
                        <div class="icon d-flex justify-content-center">
                            <span class="icon-instagram align-self-center"></span>
                        </div>
                    </a>
                </div>
                <div class="col-sm-12 col-md ftco-animate">
                    <a href="website/images/insta-3.jpg" class="insta-img image-popup"
                        style="background-image: url(website/images/insta-3.jpg);">
                        <div class="icon d-flex justify-content-center">
                            <span class="icon-instagram align-self-center"></span>
                        </div>
                    </a>
                </div>
                <div class="col-sm-12 col-md ftco-animate">
                    <a href="website/images/insta-4.jpg" class="insta-img image-popup"
                        style="background-image: url(website/images/insta-4.jpg);">
                        <div class="icon d-flex justify-content-center">
                            <span class="icon-instagram align-self-center"></span>
                        </div>
                    </a>
                </div>
                <div class="col-sm-12 col-md ftco-animate">
                    <a href="website/images/insta-5.jpg" class="insta-img image-popup"
                        style="background-image: url(website/images/insta-5.jpg);">
                        <div class="icon d-flex justify-content-center">
                            <span class="icon-instagram align-self-center"></span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
