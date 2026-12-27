@extends('layout')

@section('title', 'Edit Course - ANUSUYAS LEARNING PLATFORM')

@section('content')
<main style="max-width: 600px; margin: 2rem auto; padding: 1.5rem; background: #fff; border-radius: 8px;">
  <h2>Edit Course</h2>

  @if ($errors)
    <ul class="errors" style="color: red; margin-bottom: 1rem;">
      @foreach ($errors as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  @endif

  <form method="post" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 12px;">
    <label for="title">Course Title *</label>
    <input type="text" id="title" name="title" maxlength="100" value="{{ $title }}">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="3" maxlength="255">{{ $description }}</textarea>

    <label for="duration_weeks">Duration (in weeks) *</label>
    <input type="number" id="duration_weeks" name="duration_weeks" min="1" value="{{ $durationWeeks }}">

    <label for="level_id">Course Level *</label>
    <select id="level_id" name="level_id">
      <option value="">-- Choose a level --</option>
      @foreach ($levels as $lvl)
        <option value="{{ (int) $lvl['LevelID'] }}" {{ (int) $lvl['LevelID'] === $levelId ? 'selected' : '' }}>
          {{ $lvl['LevelName'] }}
        </option>
      @endforeach
    </select>

    <label for="file">Replace Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

    <div style="margin-top: 10px;">
      <button type="submit">Save changes</button>
      <a href="index.php" style="margin-left: 10px;">Cancel</a>
    </div>
  </form>
</main>
@endsection
