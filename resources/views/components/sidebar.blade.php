<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item nav-profile">
            <div class="nav-link">
                <div class="profile-image">
                    <img src="{{ asset('images/default_user.png') }}" alt="image"/>
                </div>
                <div class="profile-name">
                <p class="name">
                    Bienvenido Actcel
                </p>
                <p class="designation">
                    Super Admin
                </p>
                </div>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('inicio')}}">
                <i class="fa fa-home menu-icon"></i>
                <span class="menu-title">Inicio</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#productos" aria-expanded="false" aria-controls="productos">
                <i class="fa fa-box menu-icon"></i>
                    <span class="menu-title">Productos</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="productos">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link" href="{{ route('productos.index') }}">Inventario</a></li>
                    <li class="nav-item"> <a class="nav-link" href="{{ route('categorias.index') }}">Categorías</a></li>
                    <li class="nav-item"> <a class="nav-link" href="{{ route('marcas.index') }}">Marcas</a></li>
                </ul>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#pedidos" aria-expanded="false" aria-controls="pedidos">
                <i class="fa fa-bell menu-icon"></i>
                <span class="menu-title">Pedidos</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="pedidos">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link" href="#">Pendientes</a></li>
                    <li class="nav-item"> <a class="nav-link" href="#">Procesados</a></li>
                </ul>
            </div>
        </li>
        
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#marcas" aria-expanded="false" aria-controls="marcas">
                <i class="fa fa-user menu-icon"></i>
                <span class="menu-title">Gestión de Usuarios</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="marcas">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link" href="#">Usuarios</a></li>
                    <li class="nav-item"> <a class="nav-link" href="#">Roles</a></li>
                    <li class="nav-item"> <a class="nav-link" href="#">Permisos</a></li>
                </ul>
            </div>
        </li>
    </ul>
</nav>