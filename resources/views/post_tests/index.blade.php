<!DOCTYPE html>
<html>
<head>
  <title>All Posts</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

  <h2>All Posts</h2>

  <a href="{{ route('post_tests.create') }}" class="btn btn-primary mb-3">+ Add New Post</a>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Content</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach($posts as $post)
        <tr>
          <td>{{ $post->id }}</td>
          <td>{{ $post->title }}</td>
          <td>{{ $post->content }}</td>
          <td>
            <a href="{{ route('post_tests.edit', $post->id) }}" class="btn btn-sm btn-warning">Edit</a>
            <a href="{{route('post_tests.show',$post->id) }}" class="btn btn-sm btn-secondary">view</a>
            <form action="{{ route('post_tests.destroy', $post->id) }}" method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-danger">Delete</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>

</body>
</html>
