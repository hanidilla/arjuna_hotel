<div class="row">
    <div class="col-dm-12">
        <ol class="breadcrumb float-sm-right bg-white p-2 rounded">
            <li class="breadcrumb-item"><a href="{{ route('home_admin') }}">Home</a></li>
            @foreach (request()->segments() as $segment)
                <li class="breadcrumb-item">
                    <a href="{{ url(implode('/', array_slice(request()->segments(), 0, $loop->index + 1))) }}">
                        @if(is_numeric($segment) && request()->segment($loop->index) == 'content')
                            @php
                                $category = \App\Models\CategoryContentModel::find($segment);
                            @endphp
                            {{ $category ? $category->name_category_content : ucfirst($segment) }}
                        @else
                            {{ ucfirst($segment) }}
                        @endif
                    </a>
                </li>
            @endforeach
        </ol>
    </div>
</div>
