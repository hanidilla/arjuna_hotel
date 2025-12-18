@extends('dashboard.layouts.main')
@section('content')
    <div class="container mt-2">
        @include('dashboard.layouts.breadcrumb')
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                            <a href="{{Route('contact_create')}}">
                                <button type="button" class="btn btn-primary float-right">
                                    <i class="fa fa-plus"></i> Add Content
                                </button>
                            </a>
                        <h2>
                           Contact
                        </h2>

                    </div>
                    <div class="card-body">
                            <table id="example3" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Contact Name</th>
                                        <th>Contact</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($contacts as $index => $kontak)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $kontak->name_contact }}</td>
                                            <td>{{ $kontak->phone }}</td>
                                            <td>
                                                <form action=""
                                                    method="POST" style="display:inline-block;"
                                                    onsubmit="return confirm('Are you sure want to delete this Content?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fa fa-trash"></i> Delete
                                                    </button>
                                                </form>

                                                <a href="{{route('contact_edit', $kontak->id_contacts)}}"
                                                    class="btn btn-warning btn-sm">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                    </div>
                </div>
            </div>
        </div>
        <script>
            let table = new DataTable('#example3');
        </script>
    </div>
@endsection
