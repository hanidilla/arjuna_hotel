@extends('dashboard.layouts.main')
@section('content')
    <div class="container mt-2">
        @include('dashboard.layouts.breadcrumb')
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        @if ($id_category_content)
                            <a href="{{ route('content_create', ['id_category_content' => $id_category_content]) }}">
                                <button type="button" class="btn btn-primary float-right">
                                    <i class="fa fa-plus"></i> Add Content
                                </button>
                            </a>
                        @else
                            <button type="button" class="btn btn-primary float-right" disabled>
                                <i class="fa fa-plus"></i> Add Content
                            </button>
                        @endif

                        <h2>
                            Content Manager -
                            @if ($selectedCategory)
                                {{ $selectedCategory->name_category_content }}
                            @else
                                All Categories
                            @endif
                        </h2>

                    </div>
                    <div class="card-body">
                        @if (count($contents) > 0)
                            <table id="example3" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Title</th>
                                        @if($id_category_content == 4)
                                            <th>Price</th>
                                        @else
                                            <th>Content</th>
                                        @endif
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($contents as $index => $content)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $content->title_content }}</td>
                                            @if($id_category_content == 4)
                                                <td>Rp. {{ number_format((int)str_replace(['Rp', '.'], '', $content->price), 0, ',', '.') }}</td>
                                            @else
                                                <td>{{ Str::limit($content->content, 100) }}</td>
                                            @endif
                                            <td>
                                                <form action="{{ route('content_delete', ['id' => $content->id_content]) }}"
                                                    method="POST" style="display:inline-block;"
                                                    onsubmit="return confirm('Are you sure want to delete this Content?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fa fa-trash"></i> Delete
                                                    </button>
                                                </form>

                                                <a href="{{ route('content_edit', ['id_content' => $content->id_content]) }}"
                                                    class="btn btn-warning btn-sm">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p>No content available for this category.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <script>
            let table = new DataTable('#example3');
        </script>
    </div>
@endsection
