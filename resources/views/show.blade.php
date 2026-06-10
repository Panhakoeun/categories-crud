<!DOCTYPE html>
<html>
<head>
    <title>View Category</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>View Category</h4>

            <a href="{{ route('categories.index') }}"
               class="btn btn-secondary">
                Back
            </a>
        </div>

        <div class="card-body">

            <div class="mb-3">
                <strong>ID:</strong>
                {{ $category->id }}
            </div>

            <div class="mb-3">
                <strong>Name:</strong>
                {{ $category->name }}
            </div>

            <div class="mb-3">
                <strong>Description:</strong>
                {{ $category->description }}
            </div>

            <div class="mb-3">
                <strong>Status:</strong>
                {{ $category->is_active ? 'Active' : 'In-Active' }}
            </div>

            <a href="{{ route('categories.edit',$category->id) }}"
               class="btn btn-warning">
                Edit
            </a>

        </div>
    </div>

</div>

</body>
</html>
