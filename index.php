<?php 
session_start();
// SEGURIDAD: Validar sesión activa
if (!isset($_SESSION['usuario'])) { 
    header("Location: login.php"); 
    exit(); 
}

include("conexion.php"); 

$rol_usuario = $_SESSION['rol'];
$busqueda = isset($_GET['buscar']) ? mysqli_real_escape_string($conexion, $_GET['buscar']) : "";

// Contadores para las tarjetas de estadísticas
$res_total_links = mysqli_query($conexion, "SELECT id FROM links_powerbi");
$total_links = mysqli_num_rows($res_total_links);

$res_total_ofis = mysqli_query($conexion, "SELECT id FROM oficinas");
$total_ofis = mysqli_num_rows($res_total_ofis);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BI Portal | Dashboard Inteligente</title>
    <link rel="icon" type="image/png" href="logo_empresa.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root { --azul-corp: #002b5c; --azul-hover: #1a4373; }
        body { overflow-x: hidden; background-color: #f4f7f6; font-family: 'Segoe UI', system-ui, sans-serif; }
        
        #wrapper { display: flex; width: 100%; transition: all 0.3s; }
        #sidebar-wrapper { min-height: 100vh; width: 260px; background: var(--azul-corp); transition: all 0.3s; z-index: 1000; }
        #sidebar-wrapper .sidebar-heading { padding: 2.5rem 1.25rem; color: white; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        #sidebar-wrapper .list-group-item { background: transparent; color: #adb5bd; border: none; padding: 1rem 1.5rem; transition: 0.2s; }
        #sidebar-wrapper .list-group-item:hover { background: var(--azul-hover); color: white; }
        #sidebar-wrapper .list-group-item.active { background: #0d6efd !important; color: white; box-shadow: 0 4px 10px rgba(0,0,0,0.3); }
        
        #page-content-wrapper { width: 100%; flex-grow: 1; }
        .navbar-custom { background: white; border-bottom: 1px solid #dee2e6; padding: 0.8rem 1.5rem; }
        #wrapper.toggled #sidebar-wrapper { margin-left: -260px; }
        
        .card-stats { border: none; border-radius: 15px; transition: transform 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .card-reporte { border: none; border-radius: 15px; transition: transform 0.3s, box-shadow 0.3s; border-left: 5px solid #0d6efd !important; }
        .card-reporte:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
        
        .separador-oficina { border-bottom: 3px solid var(--azul-corp); color: var(--azul-corp); font-weight: bold; margin-top: 30px; margin-bottom: 20px; padding-bottom: 10px; }
        .fuera-horario { color: #dc3545 !important; font-weight: bold; }
    </style>
</head>
<body>

<div id="wrapper">
    <div id="sidebar-wrapper" class="shadow">
        <div class="sidebar-heading">
            <img src="logo_empresa.png" alt="Logo" style="width: 70px; height: auto; margin-bottom: 10px;">
            <h5 class="fw-bold">BI PORTAL</h5>
            <small class="text-white-50 text-uppercase" style="font-size: 0.7rem;">Diego Admin</small>
        </div>
        
        <div class="list-group list-group-flush nav nav-pills mt-3" id="v-pills-tab" role="tablist">
            <button class="list-group-item list-group-item-action active" id="tab-consulta" data-bs-toggle="pill" data-bs-target="#content-consulta" type="button">
                <i class="bi bi-grid-1x2-fill me-2"></i> Reportes
            </button>
            
            <?php if($rol_usuario == 'admin'): ?>
            <button class="list-group-item list-group-item-action" id="tab-publicar" data-bs-toggle="pill" data-bs-target="#content-publicar" type="button">
                <i class="bi bi-cloud-plus-fill me-2"></i> Publicar Link
            </button>
            <button class="list-group-item list-group-item-action" id="tab-oficinas" data-bs-toggle="pill" data-bs-target="#content-oficinas" type="button">
                <i class="bi bi-building-fill-gear me-2"></i> Oficinas
            </button>
            <a href="respaldar.php" class="list-group-item list-group-item-action text-warning border-top border-secondary mt-2">
                <i class="bi bi-database-fill-down me-2"></i> Generar Backup
            </a>
            <?php endif; ?>
            
            <a href="logout.php" class="list-group-item list-group-item-action mt-5 text-danger pt-4 border-top border-secondary">
                <i class="bi bi-door-open-fill me-2"></i> Salir
            </a>
        </div>
    </div>

    <div id="page-content-wrapper">
        <nav class="navbar navbar-custom d-flex justify-content-between sticky-top shadow-sm">
            <div class="d-flex align-items-center">
                <button class="btn btn-outline-dark border-0 me-3" id="menu-toggle"><i class="bi bi-list fs-3"></i></button>
                <div id="reloj-contenedor" class="d-none d-md-block border-start ps-3 text-secondary">
                    <i class="bi bi-calendar3 me-1"></i> <span id="fecha-text"></span> | 
                    <i class="bi bi-clock me-1"></i> <span id="reloj-text"></span>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <div class="text-end me-3">
                    <div class="small fw-bold text-dark"><?php echo $_SESSION['usuario']; ?></div>
                    <div class="badge bg-secondary text-uppercase" style="font-size: 0.6rem;"><?php echo $rol_usuario; ?></div>
                </div>
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px; font-weight: bold;">
                    <?php echo strtoupper(substr($_SESSION['usuario'], 0, 1)); ?>
                </div>
            </div>
        </nav>

        <div class="container-fluid p-4">
            
            <?php if(isset($_GET['status'])): ?>
                <?php if($_GET['status'] == 'backup_ok'): ?>
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> ¡Respaldo generado con éxito en /backups!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php elseif($_GET['status'] == 'error_relacion'): ?>
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                            <div>
                                <strong>Error de Integridad:</strong> No puedes eliminar la oficina <strong>"<?php echo htmlspecialchars($_GET['ofi']); ?>"</strong> porque tiene reportes vinculados.
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php elseif($_GET['status'] == 'ofi_borrada'): ?>
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-trash-fill me-2"></i> Oficina eliminada correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="tab-content">
                
                <div class="tab-pane fade show active" id="content-consulta" role="tabpanel">
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card card-stats bg-white p-3 border-start border-primary border-4">
                                <div class="small text-muted fw-bold">REPORTES</div>
                                <div class="h3 fw-bold mb-0"><?php echo $total_links; ?></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card card-stats bg-white p-3 border-start border-success border-4">
                                <div class="small text-muted fw-bold">OFICINAS</div>
                                <div class="h3 fw-bold mb-0"><?php echo $total_ofis; ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="card p-4 shadow-sm border-0 mb-4">
                        <form action="index.php" method="GET" class="input-group">
                            <input type="text" name="buscar" class="form-control bg-light" placeholder="Buscar oficina o descripción..." value="<?php echo htmlspecialchars($busqueda); ?>">
                            <button class="btn btn-primary px-4" type="submit"><i class="bi bi-search me-2"></i>Consultar</button>
                            <?php if($busqueda != ""): ?>
                                <a href="index.php" class="btn btn-outline-secondary">Limpiar Filtros</a>
                            <?php endif; ?>
                        </form>
                    </div>

                    <div class="row">
                        <?php
                        $sql = "SELECT * FROM links_powerbi";
                        if ($busqueda != "") { $sql .= " WHERE nombre_oficina LIKE '%$busqueda%' OR descripcion LIKE '%$busqueda%'"; }
                        $sql .= " ORDER BY nombre_oficina ASC";
                        
                        $resultado = mysqli_query($conexion, $sql);
                        $u_oficina = ""; 

                        if(mysqli_num_rows($resultado) > 0) {
                            while($row = mysqli_fetch_array($resultado)) { 
                                if ($u_oficina != $row['nombre_oficina']) {
                                    echo '<div class="col-12"><h5 class="separador-oficina"><i class="bi bi-building me-2"></i>' . strtoupper($row['nombre_oficina']) . '</h5></div>';
                                }
                                $u_oficina = $row['nombre_oficina'];
                                ?>
                                <div class="col-md-4 mb-4">
                                    <div class="card h-100 card-reporte shadow-sm">
                                        <div class="card-body text-center">
                                            <div class="d-flex justify-content-between mb-3">
                                                <span class="badge bg-light text-primary rounded-pill small">BI Dashboard</span>
                                                <?php if($rol_usuario == 'admin'): ?>
                                                    <a href="eliminar.php?id=<?php echo $row['id']; ?>" class="text-danger opacity-50" onclick="return confirm('¿Borrar este reporte?')"><i class="bi bi-trash"></i></a>
                                                <?php endif; ?>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-1"><?php echo $row['descripcion']; ?></h6>
                                            <p class="text-muted small mb-4">Oficina: <?php echo $row['nombre_oficina']; ?></p>
                                            <a href="<?php echo $row['url_link']; ?>" target="_blank" class="btn btn-primary w-100 rounded-pill shadow-sm fw-bold">
                                                <i class="bi bi-box-arrow-up-right me-1"></i> ABRIR REPORTE
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php } 
                        } else {
                            echo "<div class='col-12 text-center py-5 text-muted'><i class='bi bi-search fs-1'></i><p>No se encontraron resultados.</p></div>";
                        } ?>
                    </div>
                </div>

                <div class="tab-pane fade" id="content-publicar" role="tabpanel">
                    <h4 class="fw-bold mb-4">Nueva Publicación de Power BI</h4>
                    <div class="card p-5 col-lg-8 border-top border-primary border-5 shadow-sm bg-white">
                        <form action="guardar.php" method="POST">
                            <div class="mb-4">
                                <label class="fw-bold mb-1">Dependencia / Oficina</label>
                                <select name="oficina" class="form-select" required>
                                    <option value="">-- Seleccione Oficina --</option>
                                    <?php $os=mysqli_query($conexion,"SELECT * FROM oficinas ORDER BY nombre_oficina ASC"); while($o=mysqli_fetch_array($os)) echo "<option value='{$o['nombre_oficina']}'>{$o['nombre_oficina']}</option>"; ?>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="fw-bold mb-1">Título del Reporte</label>
                                <input type="text" name="descripcion" class="form-control" placeholder="Ej: Resumen de Ventas Marzo" required>
                            </div>
                            <div class="mb-4">
                                <label class="fw-bold mb-1">Enlace Web (Power BI)</label>
                                <input type="url" name="link" class="form-control" placeholder="https://app.powerbi.com/..." required>
                            </div>
                            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow">GUARDAR LINK</button>
                        </form>
                    </div>
                </div>

                <div class="tab-pane fade" id="content-oficinas" role="tabpanel">
                    <h4 class="fw-bold mb-4 text-dark">Administración de Sedes</h4>
                    <div class="row">
                        <div class="col-md-5">
                            <div class="card p-4 border-top border-success border-5 shadow-sm bg-white">
                                <h6 class="fw-bold mb-3 text-success">Registrar Nueva Oficina</h6>
                                <form action="crear_oficina.php" method="POST">
                                    <input type="text" name="nueva_oficina" class="form-control mb-3" placeholder="Nombre oficina" required>
                                    <button class="btn btn-success w-100 fw-bold">AGREGAR</button>
                                </form>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="card overflow-hidden shadow-sm bg-white">
                                <table class="table table-hover m-0">
                                    <thead class="table-dark"><tr><th class="ps-3">Oficina</th><th class="text-end pe-3">Acción</th></tr></thead>
                                    <tbody>
                                        <?php $os=mysqli_query($conexion,"SELECT * FROM oficinas ORDER BY nombre_oficina ASC"); while($o=mysqli_fetch_array($os)) echo "<tr><td class='ps-3 py-3 fw-bold text-primary'>{$o['nombre_oficina']}</td><td class='text-end pe-3'><a href='eliminar_oficina.php?id={$o['id']}' class='text-danger fs-5' onclick='return confirm(\"¿Estás seguro?\")'><i class='bi bi-trash-fill'></i></a></td></tr>"; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // RELOJ EN TIEMPO REAL
    function actualizarReloj() {
        const ahora = new Date();
        document.getElementById('fecha-text').textContent = ahora.toLocaleDateString('es-ES', {day:'2-digit', month:'long'});
        document.getElementById('reloj-text').textContent = ahora.toLocaleTimeString('es-ES', {hour:'2-digit', minute:'2-digit', second:'2-digit', hour12:true});
        const cont = document.getElementById('reloj-contenedor');
        if (ahora.getHours() >= 18) cont.classList.add('fuera-horario'); else cont.classList.remove('fuera-horario');
    }
    setInterval(actualizarReloj, 1000); actualizarReloj();

    // BOTÓN TOGGLE SIDEBAR
    document.getElementById('menu-toggle').addEventListener('click', () => {
        document.getElementById('wrapper').classList.toggle('toggled');
    });
</script>
</body>
</html>