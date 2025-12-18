@extends('dashboard.layouts.main')
@section('content')
    <div class="container mt-2">
        @include('dashboard.layouts.breadcrumb')
        <div class="row">
            <div class="col-md-12">
                <div class="card card-default">
                    <div class="card-body ps-2">
                        <form action="{{ route('contact_store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="address">Name Contact</label>
                                <input type="text" name="name_contact" id="address" class="form-control"
                                    value="{{ old('name_contact', $contacts->name_contact ?? '') }}">
                            </div>
                            <div class="form-group">
                                <label for="address">Address</label>
                                <input type="text" name="address" id="address" class="form-control"
                                    value="{{ old('address', $contacts->address ?? '') }}">
                            </div>

                            <div class="form-group">
                                <label for="phone">Phone</label>
                                <input type="text" name="phone" id="phone" class="form-control"
                                    value="{{ old('phone', $contacts->phone ?? '') }}">
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" class="form-control"
                                    value="{{ old('email', $contacts->email ?? '') }}">
                            </div>

                            <div class="form-group">
                                <label for="ig">Instagram</label>
                                <input type="text" name="ig" id="ig" class="form-control"
                                    value="{{ old('ig', $contacts->ig ?? '') }}">
                            </div>

                            <div class="form-group">
                                <label for="fb">Facebook</label>
                                <input type="url" name="fb" id="fb" class="form-control"
                                    value="{{ old('fb', $contacts->facebook ?? '') }}">
                            </div>

                            <div class="form-group">
                                <label for="tiktok">Tiktok</label>
                                <input type="url" name="tiktok" id="tiktok" class="form-control"
                                    value="{{ old('tiktok', $contacts->tiktok ?? '') }}">
                            </div>

                            <div class="form-group">
                                <label for="yt">Link YouTube</label>
                                <input type="url" name="yt" id="yt" class="form-control"
                                    value="{{ old('yt', $contacts->youtube ?? '') }}">
                            </div>

                            <div class="form-group">
                                <label for="gmaps">Google Map URL</label>
                                <input type="url" name="gmaps" id="gmaps" class="form-control"
                                    value="{{ old('gmaps', $contacts->gmaps ?? '') }}">
                            </div>

                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="{{ route('contact') }}" class="btn btn-danger">Cancel</a>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
