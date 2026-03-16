<!DOCTYPE html>
<html>
<head>
    <title>Teacher Profile Removed</title>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Profile Removed from System</h1>
        </div>
        <div class="content">
            <p>Dear {{ $teacher->name }} {{ $teacher->lastName }},</p>
            
            <p><strong>Removed Profile Details:</strong></p>
            <ul>
                <li><strong>Name:</strong> {{ $teacher->name }} {{ $teacher->lastName }}</li>
                <li><strong>Email:</strong> {{ $teacher->email }}</li>
                <li><strong>Profile ID:</strong> {{ $teacher->id }}</li>
            </ul>
        </div>
    </div>
</body>
</html>