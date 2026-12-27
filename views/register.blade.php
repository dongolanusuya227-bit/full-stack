@extends('layout')

@section('title', 'Register - ANUSUYAS LEARNING PLATFORM')

@section('content')
<main style="max-width: 600px; margin: 2rem auto; padding: 1.5rem; background: #fff; border-radius: 8px;">
  <h2>Register</h2>

  @if ($error)
    <p style="color: red; margin-bottom: 1rem;">{{ $error }}</p>
  @endif

  <form method="post" style="display: flex; flex-direction: column; gap: 12px;">
    <input type="text" name="username" placeholder="Username" value="{{ $usernameInput }}">
    <input type="password" name="password" placeholder="Password">
    <button type="submit">Register</button>
  </form>
</main>
@endsection
