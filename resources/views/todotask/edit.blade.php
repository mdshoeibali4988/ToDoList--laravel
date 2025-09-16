@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Task</h2>

    <form id="editTaskForm" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" value="{{ $task->title }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required>{{ $task->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Start Date</label>
            <input type="date" name="startdate" class="form-control"
                value="{{ $task->startdate ? \Carbon\Carbon::parse($task->startdate)->format('Y-m-d') : '' }}" required>
        </div>

        <div class="mb-3">
            <label>End Date</label>
            <input type="date" name="enddate" class="form-control"
                value="{{ $task->enddate ? \Carbon\Carbon::parse($task->enddate)->format('Y-m-d') : '' }}" required>
        </div>

        <div class="mb-3">
            <label>Upload File</label>
            <input type="file" name="fileupload" class="form-control">

            @if($task->fileupload)
                <p class="mt-2">Current File:
                    <a href="{{ asset('uploads/'.$task->fileupload) }}" target="_blank">Download</a>
                </p>
            @endif
        </div>

        <button type="submit" class="btn btn-primary mt-3">Update</button>

        <div id="message" class="mt-3"></div>
    </form>
</div>

{{-- ✅ AJAX script --}}
<script>
$(document).ready(function () {
    $('#editTaskForm').on('submit', function (e) {
        e.preventDefault();

        let formData = new FormData(this);
        formData.append('_method', 'PUT'); // Laravel expects PUT

        $.ajax({
            url: "{{ route('todotask.update', $task->id) }}", // ✅ use correct route name
            type: "POST", // must be POST because we fake PUT
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#message').html('<div class="alert alert-success">Task updated successfully!</div>');
                setTimeout(() => {
                    window.location.href = "{{ route('todotask.index') }}"; // ✅ redirect back to list
                }, 1500);
            },
            error: function (xhr) {
                let errorMsg = "Something went wrong!";
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errorMsg = "<ul>";
                    $.each(xhr.responseJSON.errors, function (key, value) {
                        errorMsg += "<li>" + value[0] + "</li>";
                    });
                    errorMsg += "</ul>";
                }
                $('#message').html('<div class="alert alert-danger">' + errorMsg + '</div>');
            }
        });
    });
});
</script>
@endsection
