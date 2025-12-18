@extends('dashboard.layouts.main')
@section('content')
    <div class="container mt-2">
        @include('dashboard.layouts.breadcrumb')
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <a href="{{ route('category_create') }}"><button type="button" class="btn btn-primary float-right">
                                <i class="fa fa-plus"></i> Add Category Content
                            </button></a>
                        <h2>
                            Category Content
                        </h2>
                        <div>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="example3" class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th><a href="" data-sort="judul_artikel">Category</a></th>
                                    <th><a href="" data-sort="id_status_artikel">Action</a></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $index => $category)
                                    <tr>
                                        <td style="width: 0%">{{ $index + 1 }}</td>
                                        <td>{{ $category->name_category_content }}</td>
                                        <td style="width: 1%; white-space: nowrap;">
                                            <a href="{{ route('category_delete', ['id' => $category->id_category_content]) }}"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this category?')">
                                                <i class="fa fa-trash"></i> Hapus
                                            </a>
                                            <button type="button" class="btn btn-warning btn-sm">
                                                <i class="fa fa-edit"></i> Edit
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
            </div>
        </div>
        <script>
            let table = new DataTable('#example3');
        </script>
    </div>
@endsection
