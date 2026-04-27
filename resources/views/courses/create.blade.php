@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4>Add New Course</h4>
            </div>

            <div class="card-body">
                <form method="POST" action="/courses">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Course Title</label>
                        <input type="text" name="title" class="form-control" placeholder="Enter course title" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Enter course description" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price (₹)</label>
                        <input type="number" name="price" class="form-control" placeholder="Enter price" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/courses" class="btn btn-secondary">Back</a>
                        <button type="submit" class="btn btn-success">Save Course</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection