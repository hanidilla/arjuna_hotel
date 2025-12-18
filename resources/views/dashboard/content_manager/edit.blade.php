@extends('dashboard.layouts.main')
@section('content')
    <style>
        #preview img {
            max-width: 100%;
            height: auto;
            margin-top: 10px;
        }

        #imageInput {
            border: 2px dashed #007bff;
            border-radius: 5px;
            padding: 20px;
            cursor: pointer;
            width: 100%;
        }

        #imageInput:hover {
            background-color: #f0f8ff;
        }
    </style>
    <div class="container mt-2">
        @include('dashboard.layouts.breadcrumb')
        <div class="row">
            <div class="col-md-12">
                <div class="card card-default">
                    <div class="card-header">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="col-md-6">
                                <h1 class="m-0">Edit</h1>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="{{ route('content') }}" class="btn btn-primary">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body ps-2">
                        <form action="{{ route('content_update', $contents->id_content) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="id_category_content" value="{{ $contents->id_category_content }}">
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" class="form-control" id="title_content" name="title_content"
                                    placeholder="Masukkan Judul"
                                    value="{{ old('title_content', $contents->title_content) }}">
                            </div>

                            @if($contents->id_category_content != 4)
                            <div class="form-group">
                                <label for="content">Content</label>
                                <textarea id="summernote" name="content" value="{{ old('content', $contents->content) }}"></textarea>
                            </div>
                            @endif

                            @if($contents->id_category_content == 4)
                            <div class="form-group">
                                <label>Price</label>
                                <input type="text" class="form-control" id="price" name="price" 
                                    placeholder="Masukkan Harga" value="{{ old('price', $contents->price) }}" onkeyup="formatCurrency(this)">
                            </div>
                            @endif

                            <div class="form-group">
                                <label for="upload_image">Upload Image</label>
                                <input type="file" id="imageInput" name="image[]" accept="image/*" multiple>
                                <div id="preview"></div>
                                <button id="cancelButton" type="button" class="btn btn-danger"
                                    style="display: none;">Cancel</button>
                            </div>

                            <button type="submit" class="btn btn-success">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function formatCurrency(input) {
            // Ambil nilai asli
            let rawValue = input.value.replace(/\D/g, '');

            // Format ke currency
            if (rawValue) {
                let formattedValue = parseInt(rawValue).toLocaleString('id-ID');
                input.value = formattedValue;
            } else {
                input.value = '';
            }

            // Simpan nilai asli di atribut hidden
            let hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = input.name;
            hiddenInput.value = rawValue;
            input.form.appendChild(hiddenInput);
        }
    </script>
@endsection()
