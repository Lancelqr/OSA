
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!-- Custom Dashboard Styles -->
<style>
    .dashboard-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border-radius: 16px;
    }
    .dashboard-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    }
</style>

</head>
<body>

    <div class="container mt-4">

        <!-- Banner Header -->
        <div class="p-5 mb-4 bg-primary text-white rounded-3 shadow-sm">
            <div class="container-fluid py-2">
                <h1 class="display-5 fw-bold">Office of Student Affairs</h1>
                <p class="col-md-8 fs-5">Welcome to the Student Affairs Management System</p>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="row g-4">

            <!-- Students -->
            <div class="col-md-3">
                <a href="{{ route('students.index') }}" class="text-decoration-none">
                    <div class="card dashboard-card h-100 text-center text-white bg-primary">
                        <div class="card-body">
                            <i class="bi bi-people-fill display-4"></i>
                            <h5 class="card-title mt-2">Students</h5>
                            <p class="card-text">Manage student records</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Staff -->
            <div class="col-md-3">
                <a href="{{ route('staff.index') }}" class="text-decoration-none">
                    <div class="card dashboard-card h-100 text-center text-white bg-success">
                        <div class="card-body">
                            <i class="bi bi-person-badge-fill display-4"></i>
                            <h5 class="card-title mt-2">Staff</h5>
                            <p class="card-text">Manage staff members</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Documents -->
            <div class="col-md-3">
                <a href="{{ route('documents.index') }}" class="text-decoration-none">
                    <div class="card dashboard-card h-100 text-center text-white bg-warning">
                        <div class="card-body">
                            <i class="bi bi-file-earmark-text-fill display-4"></i>
                            <h5 class="card-title mt-2">Documents</h5>
                            <p class="card-text">Handle document requests</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Discipline -->
            <div class="col-md-3">
                <a href="{{ route('discipline.index') }}" class="text-decoration-none">
                    <div class="card dashboard-card h-100 text-center text-white bg-danger">
                        <div class="card-body">
                            <i class="bi bi-exclamation-triangle-fill display-4"></i>
                            <h5 class="card-title mt-2">Discipline</h5>
                            <p class="card-text">Manage discipline cases</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Organizations -->
            <div class="col-md-3">
                <a href="{{ route('organizations.index') }}" class="text-decoration-none">
                    <div class="card dashboard-card h-100 text-center text-white bg-info">
                        <div class="card-body">
                            <i class="bi bi-people display-4"></i>
                            <h5 class="card-title mt-2">Organizations</h5>
                            <p class="card-text">Manage student organizations</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Publications -->
            <div class="col-md-3">
                <a href="{{ route('publications.index') }}" class="text-decoration-none">
                    <div class="card dashboard-card h-100 text-center text-white bg-secondary">
                        <div class="card-body">
                            <i class="bi bi-journal-bookmark-fill display-4"></i>
                            <h5 class="card-title mt-2">Publications</h5>
                            <p class="card-text">Manage student publications</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Sports -->
            <div class="col-md-3">
                <a href="{{ route('sports.index') }}" class="text-decoration-none">
                    <div class="card dashboard-card h-100 text-center text-white bg-dark">
                        <div class="card-body">
                            <i class="bi bi-trophy-fill display-4"></i>
                            <h5 class="card-title mt-2">Sports</h5>
                            <p class="card-text">Manage sports activities</p>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



</body>
</html>
