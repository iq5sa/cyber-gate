@if (session('success'))
    <div class="notice notice-ok" role="status">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="notice" role="alert">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="notice" role="alert">{{ $errors->first() }}</div>
@endif
