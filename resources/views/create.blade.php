<!DOCTYPE html>
<html>
<head>
    <title>Add New Member</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Add New Member</h1>

        <form method="POST" action="{{ route('members.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label for="photo" class="form-label">Member Photo</label>
                <input type="file" class="form-control" id="photo" name="photo" required>
            </div>

            <div class="mb-3">
                <label for="names" class="form-label">Full Names</label>
                <input type="text" class="form-control" id="names" name="names" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" required>
            </div>

            <button type="submit" class="btn btn-primary">Save Member</button>
        </form>
    </div>
</body>
</html>