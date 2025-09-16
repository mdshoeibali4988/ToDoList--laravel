@extends('layouts.app')

@section('content')
<h2>{{ $todotask->title }}</h2>

<p><strong>Description:</strong><br>{{ $todotask->description }}</p>
<p><strong>Start:</strong> {{ optional($todotask->startdate)->format('Y-m-d') }}</p>
<p><strong>End:</strong> {{ optional($todotask->enddate)->format('Y-m-d') }}</p>

@if($todotask->file)
  <p><strong>File:</strong> <a href="{{ asset('storage/'.$todotask->file) }}" target="_blank">Download</a></p>
@endif

<a class="btn btn-secondary" href="{{ route('todotask.index') }}">Back</a>
@endsection
