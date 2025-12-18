<section class="ftco-section ftco-no-pb ftco-room">
    <div class="container-fluid px-0">
        <div class="row no-gutters justify-content-center mb-5 pb-3">
            <div class="col-md-7 heading-section text-center ftco-animate">
                <span class="subheading">Sudi Homestay</span>
                <h2 class="mb-4">Homestay Rooms</h2>
            </div>
        </div>
        <div class="row no-gutters">
            @foreach ($roomData as $item => $row)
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
                <div class="col-lg-6">
                    <div class="room-wrap d-md-flex ftco-animate">
                        <a href="https://www.booking.com/hotel/id/sudi-guest-house.id.html#room_112346801" class="img"
                             style="background-image: url('{{ $src }}')">
                        </a>
                        <div class="half left-arrow d-flex align-items-center">
                            <div class="text p-4 text-center">
                                <p class="star mb-0"><span class="ion-ios-star"></span><span
                                        class="ion-ios-star"></span><span class="ion-ios-star"></span><span
                                        class="ion-ios-star"></span><span class="ion-ios-star"></span></p>
                                <?php echo $row->content; ?>
                                <h3 class="mb-3"><a href="rooms.html">{{ $row->title_content }}</a></h3>
                                <p class="pt-1"><a
                                        href="https://www.booking.com/hotel/id/sudi-guest-house.id.html#room_112346801"
                                        class="btn-custom px-3 py-2 rounded">Check Rate in Booking</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
