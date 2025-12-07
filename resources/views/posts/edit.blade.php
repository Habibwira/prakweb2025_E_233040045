 @extends('layout')

@section('content')
<h1>Edit Post</h1>

<form action="{{ route('posts.update', $post->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Title</label>
    <input type="text" name="title" value="{{ $post->title }}" required>

    <label>Body</label>
    <textarea name="body" required>{{ $post->body }}</textarea>

    <label>Category</label>
    <select name="category_id" required>
        @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" {{ $cat->id == $post->category_id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    <button type="submit">Update</button>
</form>
@endsection
