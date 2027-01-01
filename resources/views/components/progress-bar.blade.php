@props(['value'])

<div class="course-progress">
    <progress max="100" value="{{ $value }}" aria-label="التقدم في الدورة"></progress>
    <span>{{ $value }}%</span>
</div>
