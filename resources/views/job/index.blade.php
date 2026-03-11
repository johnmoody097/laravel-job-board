<div>
    <h1>Jobs Board</h1>

    <ul>
        @foreach ($jobs as $job)
            <li>{{ $job['title'] }} : {{ $job['salary'] }}</li>
        @endforeach
    </ul>
</div>