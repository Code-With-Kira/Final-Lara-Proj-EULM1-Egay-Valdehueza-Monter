@if (session('success'))
    <div class="ka-alert ka-alert-success" role="alert">
        <span class="ka-alert-icon">✓</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="ka-alert ka-alert-error" role="alert">
        <span class="ka-alert-icon">!</span>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="ka-alert ka-alert-error" role="alert">
        <div>
            <strong>Please check the following:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
