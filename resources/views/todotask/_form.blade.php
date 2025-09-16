@csrf

<div class="mb-3">
  <label class="form-label">Title</label>
  <input type="text" name="title" class="form-control" value="{{ old('title', $todotask->title ?? '') }}" required>
  @error('title') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
  <label class="form-label">Description</label>
  <textarea name="description" class="form-control">{{ old('description', $todotask->description ?? '') }}</textarea>
  @error('description') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label">Start Date</label>
    <input type="date" name="startdate" class="form-control" value="{{ old('startdate', optional($todotask->startdate)->format('Y-m-d') ?? '') }}">
    @error('startdate') <div class="text-danger">{{ $message }}</div> @enderror
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label">End Date</label>
    <input type="date" name="enddate" class="form-control" value="{{ old('enddate', optional($todotask->enddate)->format('Y-m-d') ?? '') }}">
    @error('enddate') <div class="text-danger">{{ $message }}</div> @enderror
  </div>
</div>

<div class="mb-3">
  <label class="form-label">File (optional)</label>
  <input type="file" name="file" class="form-control">
  @if(!empty($todotask->file))
    <small>Current file: <a href="{{ asset('storage/'.$todotask->file) }}" target="_blank">Open</a></small>
  @endif
  @error('file') <div class="text-danger">{{ $message }}</div> @enderror
</div>
