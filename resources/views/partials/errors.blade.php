@if($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>There’s a little more to fix</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
