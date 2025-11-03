<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Member Details - {{ $member->names }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header img {
            border-radius: 50%;
            width: 120px;
            height: 120px;
            object-fit: cover;
            margin-bottom: 15px;
        }
        h1 {
            margin: 0;
        }
        .section {
            margin-bottom: 25px;
        }
        .section h2 {
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .details {
            line-height: 1.8;
        }
        .details strong {
            width: 180px;
            display: inline-block;
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        @if($member->avatar)
            <img src="{{ asset('storage/' . $member->avatar) }}" alt="Avatar">
        @else
            <img src="https://ui-avatars.com/api/?name={{ urlencode($member->names) }}" alt="Default Avatar">
        @endif
        <h1>{{ $member->names }}</h1>
    </div>

    <div class="section">
        <h2>Personal Information</h2>
        <div class="details">
            <p><strong>ID Number:</strong> {{ $member->id_number }}</p>
            <p><strong>Gender:</strong> {{ ucfirst($member->gender) }}</p>
            <p><strong>Age:</strong> {{ $member->age }}</p>
        </div>
    </div>

    <div class="section">
        <h2>Contact Information</h2>
        <div class="details">
            <p><strong>Phone:</strong> {{ $member->phone }}</p>
            <p><strong>Email:</strong> {{ $member->email }}</p>
            <p><strong>Location:</strong> {{ $member->location }}</p>
            <p><strong>Emergency Contact:</strong> {{ $member->emergency_contact }}</p>
        </div>
    </div>

    <div class="section">
        <h2>Membership Details</h2>
        <div class="details">
            <p><strong>Joined Date:</strong> {{ $member->joined_date }}</p>
            <p><strong>Type:</strong> {{ ucfirst($member->membership_type) }}</p>
            <p><strong>Membership ID:</strong> {{ $member->membership_id }}</p>
            <p><strong>Active:</strong> {{ $member->is_active ? 'Yes' : 'No' }}</p>
        </div>
    </div>

    <div class="section">
        <h2>Additional Information</h2>
        <div class="details">
            <p><strong>Biography:</strong> {{ $member->bio }}</p>
            <p><strong>Skills:</strong> {{ is_array($member->skills) ? implode(', ', $member->skills) : $member->skills }}</p>
            <p><strong>Preferred Language:</strong> {{ $member->preferred_language }}</p>
            <p><strong>Occupation:</strong> {{ $member->occupation }}</p>
        </div>
    </div>

</body>
</html>
