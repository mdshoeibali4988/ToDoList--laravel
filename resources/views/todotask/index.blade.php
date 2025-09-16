@extends('layouts.app')

@section('content')
<div class="container">

    <!-- Top Buttons -->
    <div class="mb-3" id="topButtons">
        <button id="viewBtn" onclick="showSection('viewSection')" class="btn btn-primary">View</button>
        <button id="addBtn" onclick="showSection('addSection')" class="btn btn-success">Add Task</button>
        <button id="editBtn" onclick="showSection('editSection')" class="btn btn-warning">Edit Task</button>
    </div>

    <!-- ================= View Section ================= -->
    <div id="viewSection">
        <h3>Task List</h3>
        <table class="table table-bordered" id="taskTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>File</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->description }}</td>
                    <td>{{ $task->startdate }}</td>
                    <td>{{ $task->enddate }}</td>
                    <td>
                        @if($task->fileupload)
                            <a href="{{ asset('uploads/'.$task->fileupload) }}" target="_blank">View File</a>
                        @else
                            <span class="text-danger">No File</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div>
            {{ $tasks->links() }}
        </div>
    </div>

    <!-- ================= Add Section ================= -->
    <div id="addSection" style="display:none;">
        <h3>Add Task</h3>
        <div id="message"></div>
        <form id="addTaskForm" enctype="multipart/form-data">
            @csrf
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
                <label>File Upload</label>
                <input type="file" name="fileupload" class="form-control">
            </div>
            <button type="submit" class="btn btn-success">Save Task</button>
        </form>
    </div>

    <!-- ================= Edit Section ================= -->
    <div id="editSection" style="display:none;">
        <h3>Edit Task</h3>
        <p>Select a task to edit:</p>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->description }}</td>
                    <td>
                        <a href="{{ route('todotask.edit', $task->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    </td>
                    <td>
                        <form action="{{ route('todotask.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination again -->
        <div>
            {{ $tasks->links() }}
        </div>
    </div>

</div>

<!-- ================= JavaScript ================= -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function showSection(section) {
    // Hide all
    document.getElementById('viewSection').style.display = 'none';
    document.getElementById('addSection').style.display = 'none';
    document.getElementById('editSection').style.display = 'none';

    // Show selected section
    document.getElementById(section).style.display = 'block';

    // Hide respective button
    document.getElementById('viewBtn').style.display = (section === 'viewSection') ? 'none' : 'inline-block';
    document.getElementById('addBtn').style.display = (section === 'addSection') ? 'none' : 'inline-block';
    document.getElementById('editBtn').style.display = (section === 'editSection') ? 'none' : 'inline-block';
}

// Default load
showSection('viewSection');

// AJAX Add Task
$('#addTaskForm').on('submit', function (e) {
    e.preventDefault();
    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('todotask.store') }}",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            $('#message').html('<div class="alert alert-success">Task Created Successfully!</div>');

            // Reset form
            $('#addTaskForm')[0].reset();

            // Append new task row into View table
            let newRow = `<tr>
                <td>${response.task.id}</td>
                <td>${response.task.title}</td>
                <td>${response.task.description}</td>
                <td>${response.task.startdate}</td>
                <td>${response.task.enddate}</td>
                <td>${response.task.fileupload ? '<a href="/uploads/' + response.task.fileupload + '" target="_blank">View File</a>' : '<span class="text-danger">No File</span>'}</td>
            </tr>`;
            $('#taskTable tbody').append(newRow);

            // Switch to view section automatically
            showSection('viewSection');
        },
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
</script>
@endsection
