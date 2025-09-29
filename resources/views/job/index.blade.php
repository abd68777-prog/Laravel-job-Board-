<div>
    <h1>Job Board</h1>
    <h3>My Name is {{ $name }}</h3>
    <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ullam quisquam expedita error suscipit temporibus ipsam, officia incidunt vitae minima aspernatur! Fuga officiis reiciendis repudiandae molestiae recusandae sint magni commodi sunt!</p>
    @foreach ($jobs as $job)
    <div>{{ $job['title'].$job['Salary'] }}</div>    
    @endforeach
</div>
