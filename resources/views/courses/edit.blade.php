<form method="POST" action="/courses/{{ $course->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $course->title }}"><br>
    <textarea name="description">{{ $course->description }}</textarea><br>
    <input type="number" name="price" value="{{ $course->price }}"><br>

    <button type="submit">Update</button>
</form>