<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Application #{{ $application->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 30px;
            color: #333;
            line-height: 1.5;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
        }
        .section {
            margin-bottom: 20px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
        }
        .label {
            font-weight: bold;
            color: #1a202c;
            display: inline-block;
            width: 160px;
        }
        ul {
            margin: 5px 0 0 20px;
        }
        a {
            color: #1a73e8;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h2>Application #{{ $application->id }}</h2>

    <div class="section">
        <div><span class="label">User:</span> {{ $application->user->name }} ({{ $application->user->email }})</div>
        <div><span class="label">Contact Email:</span> {{ $application->contact_email }}</div>
        <div><span class="label">Contact Phone:</span> {{ $application->contact_phone }}</div>
        <div><span class="label">Date of Birth:</span> {{ optional($application->date_of_birth)->toDateString() }}</div>
        <div><span class="label">Gender:</span> {{ ucfirst($application->gender) }}</div>
        <div><span class="label">Country:</span> {{ $application->country }}</div>
    </div>

    <div class="section">
        <div><span class="label">Comments:</span></div>
        <p style="margin-left: 20px;">{{ $application->comments ?: 'No comments provided.' }}</p>
    </div>

    <div class="section">
        <div><span class="label">Files:</span></div>
        @if(!empty($application->files))
            <ul>
                @foreach($application->files as $file)
                    @php
                        $fileName = basename($file);
                        $fileUrl = asset('storage/' . $file);
                    @endphp
                    <li>
                        <a href="{{ $fileUrl }}" target="_blank">{{ $fileName }}</a>
                    </li>
                @endforeach
            </ul>
        @else
            <p style="margin-left: 20px;">No files uploaded.</p>
        @endif
    </div>
</body>
</html>
