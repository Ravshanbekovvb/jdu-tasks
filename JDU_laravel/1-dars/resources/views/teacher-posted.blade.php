<!DOCTYPE html>
<html>
<head>
    <title>Teacher Profile Created</title>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome to Our Teacher Portal!</h1>
        </div>
        <div class="content">
            <p>Dear {{ $teacher->name }} {{ $teacher->lastName }},</p>
            
            <p>Congratulations!</p>
            
            <p><strong>Your Details:</strong></p>
            <ul>
                <li><strong>Name:</strong> {{ $teacher->name }} {{ $teacher->lastName }}</li>
                <li><strong>Email:</strong> {{ $teacher->email }}</li>
                <li><strong>Profile ID:</strong> {{ $teacher->id }}</li>
            </ul>
        </div>
    </div>
</body>
</html>