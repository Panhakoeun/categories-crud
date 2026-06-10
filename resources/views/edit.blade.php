<!DOCTYPE html>
<html>
<head>
    <title>Edit Category</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h3>Edit Category</h3>

<form action="{{ route('categories.update',$category->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Name</label>

        <input type="text"
               name="name"
               class="form-control"
               value="{{ $category->name }}">

    </div>

    <div class="mb-3">

        <label>Description</label>

        <textarea name="description"
                  class="form-control">{{ $category->description }}</textarea>

    </div>

    <div class="mb-3">

        <label>Status</label>

        <select name="is_active"
                class="form-control">

            <option value="1"
            {{ $category->is_active ? 'selected' : '' }}>
                Active
            </option>

            <option value="0"
            {{ !$category->is_active ? 'selected' : '' }}>
                In-Active
            </option>

        </select>

    </div>

    <button class="btn btn-primary">
        Update
    </button>

</form>

</div>

</body>
</html>