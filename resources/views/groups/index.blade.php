<!DOCTYPE html>
<html>
<head>
    <title>Study Groups</title>
</head>
<body>
    <h1>Danh sách nhóm học</h1>

    @foreach($groups as $group)
        <div style="border:1px solid black; margin:10px; padding:10px;">
            <h2>{{ $group->name }}</h2>
            <p>{{ $group->description }}</p>
            <p>Số lượng: {{ $group->max_members }}</p>
        </div>
    @endforeach

</body>
</html>