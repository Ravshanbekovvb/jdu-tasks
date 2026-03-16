<!DOCTYPE html>
<html>
<head>
    <title>Teacher Profile Updated</title>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Profile Updated Successfully!</h1>
        </div>
        <div class="content">
            <p>Dear {{ $teacher->name }} {{ $teacher->lastName }},</p>
                       
            <p><strong>Updated Details:</strong></p>
            <ul>
                <li><strong>Name:</strong> {{ $teacher->name }} {{ $teacher->lastName }}</li>
                <li><strong>Email:</strong> {{ $teacher->email }}</li>
                <li><strong>Profile ID:</strong> {{ $teacher->id }}</li>
                <li><strong>Last Updated:</strong> {{ $teacher->updated_at->format('d M Y, H:i') }}</li>
            </ul>
        </div>
    </div>
</body>
</html>