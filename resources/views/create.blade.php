<!DOCTYPE html>
<html>
<head>
    <title>Create Category</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h3>Add Category</h3>

<form action="{{ route('categories.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label>Name</label>

        <input type="text"
               name="name"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Description</label>

        <textarea name="description"
                  class="form-control"></textarea>
    </div>

    <div class="mb-3">

        <label>Status</label>

        <select name="is_active"
                class="form-control">

            <option value="1">Active</option>
            <option value="0">In-Active</option>

        </select>

    </div>

    <button class="btn btn-success">
        Save
    </button>

</form>

</div>

</body>
</html>