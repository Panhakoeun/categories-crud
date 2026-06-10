<!DOCTYPE html>
<html>

<head>
    <title>Categories</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4>Categories</h4>

                <a href="{{ route('categories.create') }}"
                    class="btn btn-primary">
                    Add Category
                </a>
            </div>

            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif

                <table class="table table-bordered">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Is Active</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($categories as $category)

                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->description }}</td>

                            <td>
                                {{ $category->is_active ? 'Active' : 'In-Active' }}
                            </td>

                            <td>

                                <a href="{{ route('categories.show',$category->id) }}"
                                    class="btn btn-info btn-sm">
                                    View
                                </a>

                                <a href="{{ route('categories.edit',$category->id) }}"
                                    class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('categories.destroy',$category->id) }}"
                                    method="POST"
                                    style="display:inline">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>