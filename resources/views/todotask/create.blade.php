@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Task</h2>

    <form id="taskForm" enctype="multipart/form-data">
        @csrf <!-- required in Laravel -->

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label>Start Date</label>
            <input type="date" name="startdate" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>End Date</label>
            <input type="date" name="enddate" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Upload File</label>
            <input type="file" name="fileupload" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Save Task</button>
    </form>

    <div id="message" class="mt-3"></div>
</div>

<script>
$(document).ready(function () {
    $('#taskForm').on('submit', function (e) {
        e.preventDefault(); // ⛔ Prevent normal page reload

        var formData = new FormData(this); // collect all form data (including file)

        $.ajax({
            url: "{{ route('todotask.store') }}", // our Laravel route
            type: "POST",
            data: formData,
            processData: false, // required for file upload
            contentType: false, // required for file upload
            success: function (response) {
    $('#message').html('<div class="alert alert-success">Task Created Successfully!</div>');

    // Redirect to home/index page after 1.5 seconds
    setTimeout(() => {
        window.location.href = "{{ route('todotask.index') }}";
    }, 1500);
}
,
            error: function (xhr) {
                let errors = xhr.responseJSON.errors;
                let errorMsg = "<ul>";
                $.each(errors, function (key, value) {
                    errorMsg += "<li>" + value[0] + "</li>";
                });
                errorMsg += "</ul>";
                $('#message').html('<div class="alert alert-danger">' + errorMsg + '</div>');
            }
        });
    });
});
</script>

@endsection
