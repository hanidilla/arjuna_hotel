@extends('website.layouts.main')
@section('content')
<div class="hero-wrap" style="background-image: url('website/images/bg_3.jpg');">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text d-flex align-itemd-center justify-content-center">
      <div class="col-md-9 ftco-animate text-center d-flex align-items-end justify-content-center">
        <div class="text">
          <p class="breadcrumbs mb-2"><span class="mr-2"><a href="index.html">Home</a></span> <span>Restaurant</span></p>
          <h1 class="mb-4 bread">Restaurant</h1>
        </div>
      </div>
    </div>
  </div>
</div>

<section class="ftco-section">
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <div class="single-slider-resto mb-4 mb-md-0 owl-carousel">
          <div class="item">
            <div class="resto-img rounded" style="background-image: url(website/images/menu-10.jpg);background-repeat:no-repeat;"></div>
          </div>
          <div class="item">
            <div class="resto-img rounded" style="background-image: url(website/images/menu-11.jpg);background-repeat:no-repeat;"></div>
          </div>
          <div class="item">
            <div class="resto-img rounded" style="background-image: url(website/images/menu-12.jpg);background-repeat:no-repeat;"></div>
          </div>
        </div>
      </div>
      <div class="col-md-6 pl-md-5">
        <div class="heading-section mb-4 my-5 my-md-0">
          <span class="subheading">Arjuna Hotel Restoran</span>
          <h2 class="mb-4">Breakfast</h2>
        </div>
        <p>From 7.00 am to 10 am </p>
        <p>Our staff will prepare you a copious breakfast every morning. You will always have choice between 
          a continental breakfast composed of bread coming with egg and bacon/sausages or coming with jam, 
          honey and butter. You will have another option for a more traditional breakfast made of fried rice/noodles 
          with vegetables, egg and thin slices of chicken. Furthermore, this appealing first meal will be accompanied 
          with tasty natural juice or fruit plater and fresh tea or quality coffee. You can enjoy this delightful breakfast at 
          the table of our restaurant or in the more intimate area next to your room.</p>
          <p><a href="https://www.arjuna-homestay.com/wp-content/uploads/2020/02/171011_LaTerrasse_A4Land-2.pdf" target="_blank" 
            class="btn btn-secondary rounded">Our Menu</a></p>
      </div>
    </div>
  </div>
</section>

@include('website.section.restoran')
@endsection