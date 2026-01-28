<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Hobbies - @yield('title')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4F46E5;
            --primary-light: #818CF8;
            --secondary: #10B981;
            --accent: #F59E0B;
            --light: #F9FAFB;
            --dark: #1F2937;
            --gray: #6B7280;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --hover-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: var(--light);
            color: var(--dark);
            padding-top: 0;
        }
        
        /* Navigation */
        .navbar {
            background: white;
            box-shadow: var(--card-shadow);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            color: var(--primary);
            font-weight: 600;
            font-size: 1.5rem;
        }
        
        .nav-link {
            color: var(--gray);
            font-weight: 500;
            transition: color 0.2s;
        }
        
        .nav-link:hover {
            color: var(--primary);
        }
        
        /* Cards */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-4px);
            box-shadow: var(--hover-shadow);
        }
        
        /* Buttons */
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 500;
        }
        
        .btn-primary:hover {
            background-color: #4338CA;
            border-color: #4338CA;
            transform: translateY(-2px);
        }
        
        .btn-success {
            background-color: var(--secondary);
            border-color: var(--secondary);
            border-radius: 8px;
        }
        
        .btn-warning {
            background-color: var(--accent);
            border-color: var(--accent);
            color: white;
            border-radius: 8px;
        }
        
        /* Badges */
        .badge {
            border-radius: 20px;
            padding: 6px 12px;
            font-weight: 500;
            font-size: 0.8rem;
        }
        
        .badge-primary { background-color: var(--primary-light); }
        .badge-success { background-color: var(--secondary); }
        .badge-warning { background-color: var(--accent); }
        .badge-info { background-color: #0EA5E9; }
        .badge-purple { background-color: #8B5CF6; }
        .badge-pink { background-color: #EC4899; }
        .badge-teal { background-color: #14B8A6; }
        
        /* Forms */
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #D1D5DB;
            padding: 12px 16px;
            transition: all 0.2s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        /* Alerts */
        .alert {
            border-radius: 8px;
            border: none;
        }
        
        /* Footer */
        footer {
            margin-top: 60px;
            padding: 30px 0;
            background-color: white;
            border-top: 1px solid #E5E7EB;
        }
        
        /* Utilities */
        .rounded-lg { border-radius: 12px; }
        .shadow-sm { box-shadow: var(--card-shadow); }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fadeIn {
            animation: fadeIn 0.5s ease-out;
        }
        
        /* Category colors */
        .category-olahraga .category-badge { background-color: #EF4444 !important; }
        .category-seni .category-badge { background-color: #8B5CF6 !important; }
        .category-teknologi .category-badge { background-color: #3B82F6 !important; }
        .category-musik .category-badge { background-color: #F59E0B !important; }
        .category-game .category-badge { background-color: #10B981 !important; }
        .category-membaca .category-badge { background-color: #EC4899 !important; }
        .category-lainnya .category-badge { background-color: #6B7280 !important; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <span style="color: var(--primary);">🎯</span> MyHobbies
            </a>
            <div class="d-flex">
                <a class="nav-link me-4" href="{{ url('/') }}">
                    <i class="fas fa-home me-1"></i> Home
                </a>
                <a class="nav-link" href="{{ route('admin.hobbies') }}">
                    <i class="fas fa-cog me-1"></i> Admin
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container py-4 animate-fadeIn">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-2"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <p class="text-muted mb-0">
                &copy; {{ date('Y') }} MyHobbies • Made with Laravel
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS + Font Awesome -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    
    @stack('scripts')
</body>
</html>