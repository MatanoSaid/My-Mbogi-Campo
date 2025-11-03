<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Event - {{ $event->title }}</title>
    <style>
        /* Basic print styles */
        body {
            font-family: Arial, sans-serif;
            margin: 20mm; /* A typical print margin */
            color: #333;
        }
        h1 {
            color: #1a202c;
            margin-bottom: 10px;
        }
        p {
            margin-bottom: 5px;
            line-height: 1.5;
        }
        .section-title {
            font-size: 1.2em;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        /* Optional: Hide elements that shouldn't print */
        @media print {
            body {
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
    {{-- If you use Tailwind, you might consider compiling a dedicated print CSS --}}
    {{-- <link href="{{ asset('css/app.css') }}" rel="stylesheet"> --}}
</head>
<body>
    <h1>Event Details: {{ $event->title }}</h1>

    <p><strong>Status:</strong> {{ ucfirst($event->status) }}</p>
    <p><strong>Organizer:</strong> {{ $event->organizer->names ?? 'N/A' }}</p>
    <p><strong>Location:</strong> {{ $event->location ?? 'Not specified' }}</p>

    <div class="section-title">Schedule</div>
    <p><strong>Start Date:</strong> {{ $event->start_date->format('d M Y, h:i A') }}</p>
    <p><strong>End Date:</strong> {{ $event->end_date ? $event->end_date->format('d M Y, h:i A') : 'Ongoing' }}</p>

    <div class="section-title">Description</div>
    <div>{!! $event->description ?? 'No description provided.' !!}</div>

    <div class="section-title">Timestamps</div>
    <p><strong>Created On:</strong> {{ $event->created_at->format('d M Y, h:i A') }}</p>
    <p><strong>Last Updated:</strong> {{ $event->updated_at->format('d M Y, h:i A') }}</p>

    <script>
        // Automatically trigger print dialog when the page loads
        window.onload = function() {
            window.print();
            // Optional: Close the window after printing (might not work in all browsers for security reasons)
            // window.onafterprint = function() { window.close(); };
        };
    </script>
</body>
</html>