<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Motorcycle - {{ $motorcycle->brand }} {{ $motorcycle->model }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Motorcycle: {{ $motorcycle->brand }} {{ $motorcycle->model }}</h3>
                    </div>
                    <div class="card-body">
                        <p>This is the edit form for motorcycle ID: {{ $motorcycle->id }}</p>
                        <p><strong>Brand:</strong> {{ $motorcycle->brand }}</p>
                        <p><strong>Model:</strong> {{ $motorcycle->model }}</p>
                        <p><strong>Year:</strong> {{ $motorcycle->year }}</p>
                        <p><strong>Price:</strong> ${{ number_format($motorcycle->price, 2) }}</p>
                        
                        <div class="mt-4">
                            <a href="{{ route('motorcycles.show', $motorcycle->id) }}" class="btn btn-secondary">Back to Details</a>
                            <a href="{{ route('motorcycles.index') }}" class="btn btn-outline-secondary">View All Motorcycles</a>
                        </div>
                        
                        <div class="alert alert-info mt-4">
                            <strong>Note:</strong> This is a basic edit view. You can expand this form with actual edit functionality.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>