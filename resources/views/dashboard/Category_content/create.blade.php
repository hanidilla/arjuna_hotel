@extends('dashboard.layouts.main')
@section('content')
    <div class="container mt-2">
        @include('dashboard.layouts.breadcrumb')
        <div class="row">
            <div class="col-md-12">
                <div class="card card-default">
                    <div class="card-header">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="col-md-6">
                                <h1 class="m-0">Create Content</h1>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="{{ route('category') }}" class="btn btn-primary">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body ps-2">
                        <form action="{{ route('category_store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group" style=''>
                                <label>Category</label>
                                <input type="text" class="form-control" id="title_content" name="add_category"
                                    placeholder="Masukkan Judul">
                            </div>
                            <button type="submit" class="btn btn-success">Submit</button>
                            <a href="{{ route('category') }}" class="btn btn-danger">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection()
