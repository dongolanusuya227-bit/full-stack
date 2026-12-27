@extends('layout')

@section('title', 'Delete Course - ANUSUYAS LEARNING PLATFORM')

@section('content')
<main style="max-width: 600px; margin: 2rem auto; padding: 1.5rem; background: #fff; border-radius: 8px;">
  <h2>Delete Course</h2>

  @if ($error)
    <p class="error" style="color: red;">{{ $error }}</p>
  @endif

  <p>Are you sure you want to delete <strong>{{ $course['Title'] }}</strong>?</p>

  <form method="post" style="margin-top: 15px;">
    <button type="submit">Yes, delete</button>
    <a href="index.php" style="margin-left: 10px;">Cancel</a>
  </form>
</main>
@endsection
