<!-- resources/views/layouts/layout.blade.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion de stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    
    
    
    <style>

        body{
            font-family: 'Poppins', sans-serif;
            font-size: 13px;


    }
        
        /* Barre du haut */

        .top-bar {
    height: 120px;                    
    background: linear-gradient(135deg, #031348, #0d1e57, #4772cf);
    position: fixed;               
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 50px;
    color: white;
}



        /* Texte à gauche dans la barre du haut */
        .top-bar .left-text {
            width: 300px;
            margin-left: 20px;
            text-align: center;
            line-height: 1.3;
            color: #e0f7fa;
            font-weight: 100px;
            user-select: none;
   
        }

        /* Conteneur pour logo + bouton déconnexion */
        .top-bar .right-area {
            display: flex;
            align-items: center;
            margin-right: 20px;
        }

        .top-bar .right-area img {
           height: 96px;    
            margin-right: 15px;
            margin-bottom: 5px;
        }
       
        /* Bouton déconnexion */
       .logout-btn {
    background-color: transparent;
    border: 2px solid #fff;
    color: white;
    border-radius: 50%;
    font-size: 1.2rem;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.3s ease, transform 0.2s ease;
    margin-right: 0px;
}

.logout-btn:hover {
    background-color: #d32f2f;
    transform: rotate(90deg);
}

        /* Sidebar */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(135deg, #031348, #0d1e57, #4772cf);
            backdrop-filter: blur(8px);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            box-shadow: 2px 0 10px rgba(0,0,0,0.15);
            padding: 20px 15px;
              padding-top: 130px;  
           
        }

        .sidebar h4 {
            font-weight: 700;
            margin-bottom: 20px;
            color: #e0f7fa;
        }

        /* Sidebar liens */
        .nav-link {
            color: #e0f7fa;
            font-weight: 600;
            margin-bottom: 12px;
            padding: 8px 30px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: background-color 0.25s ease, color 0.25s ease, transform 0.3s ease;
        }

        .nav-link:hover {
            background: linear-gradient(90deg, #12519ac4, #75c8efc7);
            color: white !important;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(33, 150, 243, 0.5);
            transform: translateX(5px);
            transition: all 0.3s ease;
        }

        .nav-link:hover i {
            color: white;
            transition: color 0.3s ease;
        }

        hr.sidebar-divider {
            border-color: rgba(255, 255, 255, 0.484);
            margin: 20px 0;
        }

        /* Contenu principal */
        

        .content-area {
    padding: 90px 30px 30px 30px;
    flex-grow: 1;
    background-color: #f0f4f8;
    min-height: 100vh;
    color: #222;
    box-shadow: inset 0 0 15px rgba(0,0,0,0.05);
     padding-top: 130px; 
}

        .table {
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    
}
.table th {
    background-color:#4a90e2;
    color: white;
    font-weight: 600;
}
.table td {
    background-color: #ffffff;
}



.btn-outline-primary {
    border-color: #3f51b5;
    color: #3f51b5;
}
.btn-outline-primary:hover {
    background-color: #3f51b5;
    color: white;
}
.custom-header {
    background-color:  #4a90e2;
    color: white;
    font-weight: bold;
    font-size: 18px;
}


.card:hover {
    transform: scale(1.05);
    background-color: #f8f9fa;
}



    </style>
</head>
<body>

    <!-- Barre en haut (non fixe) -->
    <div class="top-bar">
        <!-- Texte à gauche -->
        <div class="left-text">
            <div>Ministère de l'intérieur</div>
            <div>Wilaya de la région Dakhla Oued Eddahab</div>
            <div>Province Oued Eddahab</div>
            <div>SG</div>
            <div>DRHMG</div>
        </div>

        <!-- À droite : logo + bouton déconnexion -->
        <div class="right-area">
            <img src="{{ asset('images/logo-ministere.png') }}" alt="Logo Ministère">
 <form method="POST" action="{{ route('logout') }}" style="margin:0;">
    @csrf
    <button type="submit" class="logout-btn" title="Se déconnecter">
        <i class="fas fa-power-off"></i>
    </button>
</form>


        </div>
    </div>

    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar">
            <h4>Menu</h4>
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link" href="{{ url('/dashboard') }}"><i class="fas fa-home"></i> Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/articles') }}"><i class="fas fa-newspaper"></i>Catalogue</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/entrees') }}"><i class="fas fa-arrow-down"></i> Entrées</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/sorties') }}"><i class="fas fa-arrow-up"></i> Sorties</a></li>

               @if(auth()->user()->role === 'admin')
                    <hr class="sidebar-divider">
                    <li class="nav-item"><a class="nav-link"  href="{{ url('/fournisseurs') }}"><i class="fas fa-truck"></i> Fournisseurs</a></li>
                    <li class="nav-item"><a class="nav-link"  href="{{ url('/divisions') }}"><i class="fas fa-layer-group"></i> Divisions</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/categories') }}"><i class="fas fa-tags"></i> Catégories</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/users') }}"><i class="fas fa-users"></i> Utilisateurs</a></li>
                
                @endif
            </ul>
        </div>

        <!-- Contenu -->
        <div class="content-area">
            @yield('content')
        </div>
    </div>

</body>
</html>