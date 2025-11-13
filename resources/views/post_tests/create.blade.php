<!DOCTYPE html>
<html>
<head>
  <title>Create Post</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

  <h2>Create New Post</h2>

  <form action="{{ route('post_tests.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label class="form-label">Title</label>
      <input type="text" name="title" class="form-control" placeholder="Enter title" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Content</label>
      <textarea name="content" class="form-control" rows="5" placeholder="Enter content" required></textarea>
    </div>
    <button type="submit" class="btn btn-success">Save</button>
    <a href="{{ route('post_tests.index') }}" class="btn btn-secondary">Back</a>
  </form>

</body>
</html>
