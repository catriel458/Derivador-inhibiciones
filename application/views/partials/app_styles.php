<style>
    :root {
        --accent-color: #009AAE;
        --accent-light: #00B8CC;
        --accent-dark: #007A8A;
        --sidebar-width: 280px;
        --header-height: 70px;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        min-height: 100vh;
    }

    /* Sidebar Styles */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: var(--sidebar-width);
        height: 100vh;
        background: linear-gradient(180deg, var(--accent-color) 0%, var(--accent-dark) 100%);
        z-index: 1000;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 4px 0 20px rgba(0, 154, 174, 0.15);
    }

    .sidebar.collapsed {
        width: 80px;
    }

    .sidebar-header {
        padding: 1.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .sidebar-header .logo {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .sidebar-header .brand-text {
        color: white;
        font-weight: 600;
        font-size: 1.25rem;
        opacity: 1;
        transition: opacity 0.3s ease;
    }

    .sidebar.collapsed .brand-text {
        opacity: 0;
    }

    .sidebar-nav {
        padding: 1rem 0;
    }

    .nav-item {
        margin: 0.25rem 1rem;
    }

    .nav-link {
        display: flex;
        align-items: center;
        padding: 0.875rem 1rem;
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .nav-link:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        transform: translateX(5px);
    }

    .nav-link.active {
        background: rgba(255, 255, 255, 0.2);
        color: white;
    }

    .nav-link i {
        font-size: 1.25rem;
        margin-right: 1rem;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .nav-link:hover i {
        transform: scale(1.1);
    }

    .nav-link span {
        opacity: 1;
        transition: opacity 0.3s ease;
    }

    .sidebar.collapsed .nav-link span {
        opacity: 0;
    }

    /* Main Content */
    .main-content {
        margin-left: var(--sidebar-width);
        transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .main-content.expanded {
        margin-left: 80px;
    }

    /* Header */
    .header {
        background: white;
        height: var(--header-height);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        padding: 0 2rem;
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .sidebar-toggle {
        background: none;
        border: none;
        font-size: 1.5rem;
        color: var(--accent-color);
        cursor: pointer;
        padding: 0.5rem;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .sidebar-toggle:hover {
        background: rgba(0, 154, 174, 0.1);
        transform: rotate(180deg);
    }

    .header-title {
        margin-left: 1rem;
        font-weight: 600;
        color: #2c3e50;
    }

    .header-actions {
        margin-left: auto;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .user-menu {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.5rem 1rem;
        background: var(--accent-color);
        color: white;
        border-radius: 25px;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .user-menu:hover {
        background: var(--accent-light);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 154, 174, 0.3);
    }

    .user-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Content Area */
    .content {
        padding: 2rem;
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Cards */
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--accent-color), var(--accent-light));
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 154, 174, 0.15);
    }

    .stat-card:hover::before {
        transform: scaleX(1);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--accent-color), var(--accent-light));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }

    .stat-change {
        font-size: 0.85rem;
        font-weight: 600;
    }

    .stat-change.positive {
        color: #28a745;
    }

    .stat-change.negative {
        color: #dc3545;
    }

    /* Chart Card */
    .chart-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        margin-top: 2rem;
    }

    .chart-placeholder {
        height: 300px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 50%, #dee2e6 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        font-size: 1.1rem;
        position: relative;
        overflow: hidden;
    }

    .chart-placeholder::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(0, 154, 174, 0.1), transparent);
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
        100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }

    /* Tramite Template Styles */
    .tramite-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .tramite-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .tramite-header h2 {
        color: #2c3e50;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .tramite-header p {
        color: #6c757d;
        font-size: 1.1rem;
        margin-bottom: 0;
    }

    /* Squircle Boxes Container */
    .tramite-boxes-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Individual Squircle Box */
    .squircle-box {
        aspect-ratio: 1;
        background: white;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        cursor: pointer;
        border: 2px solid transparent;
    }

    .squircle-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--box-color, var(--accent-color));
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .squircle-box:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 12px 40px rgba(0, 154, 174, 0.2);
        border-color: var(--box-color, var(--accent-color));
    }

    .squircle-box:hover::before {
        transform: scaleX(1);
    }

    .squircle-box i {
        font-size: 3rem;
        color: var(--box-color, var(--accent-color));
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }

    .squircle-box:hover i {
        transform: scale(1.1);
        color: var(--box-color, var(--accent-color));
    }

    .squircle-box h4 {
        color: #2c3e50;
        font-size: 1.25rem;
        font-weight: 600;
        margin: 0;
        transition: color 0.3s ease;
    }

    .squircle-box:hover h4 {
        color: var(--box-color, var(--accent-color));
    }

    .box-description {
        color: #6c757d;
        font-size: 0.9rem;
        margin-top: 0.5rem;
        margin-bottom: 0;
        transition: color 0.3s ease;
    }

    .squircle-box:hover .box-description {
        color: var(--box-color, var(--accent-color));
    }

    .squircle-box-link {
        display: block;
        color: inherit;
        text-decoration: none !important;
    }

    .squircle-box-link:hover {
        color: inherit;
        text-decoration: none !important;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .tramite-boxes-container {
            gap: 1.5rem;
        }
        
        .squircle-box {
            padding: 1.5rem;
        }
        
        .squircle-box i {
            font-size: 2.5rem;
        }
        
        .squircle-box h4 {
            font-size: 1.1rem;
        }
    }

    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }
        
        .sidebar.show {
            transform: translateX(0);
        }
        
        .main-content {
            margin-left: 0;
        }
        
        .content {
            padding: 1rem;
        }
        
        .tramite-boxes-container {
            grid-template-columns: 1fr;
            gap: 1rem;
            max-width: 400px;
        }
        
        .tramite-header h2 {
            font-size: 2rem;
        }
        
        .tramite-header {
            margin-bottom: 2rem;
        }
    }

    @media (max-width: 480px) {
        .squircle-box {
            padding: 1rem;
        }
        
        .squircle-box i {
            font-size: 2rem;
        }
        
        .squircle-box h4 {
            font-size: 1rem;
        }
    }
</style>
