@extends('layouts.app')

@section('content')

<h2 class="mb-3">Courses</h2>

<a href="/courses/create" class="btn btn-success mb-3">+ Add Course</a>

<div class="row">
@foreach($courses as $course)
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-body">
                <h5>{{ $course->title }}</h5>
                <p>{{ $course->description }}</p>
                <p><strong>₹{{ $course->price }}</strong></p>

                <a href="/courses/{{ $course->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                <form action="/courses/{{ $course->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>

                <form action="/buy/{{ $course->id }}" method="POST" class="mt-2">
                    @csrf
                    <button class="btn btn-primary btn-sm">Buy Now</button>
                </form>
            </div>
        </div>
    </div>
@endforeach
</div>

@endsection