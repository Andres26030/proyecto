<?=$cabecerapag?>

<div class="container mt-4">
    

    <?php if (session()->getFlashdata('mensaje')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('mensaje') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <!-- Título y Botón de Agregar-->
    <h1 class="display-4 font-weight-bold mb-4">Lista de Tributos</h1>

    <!-- Botón de Agregar con estilo mejorado-->
    <a class="btn btn-success btn-lg mb-4 shadow-sm" href="<?=base_url("crear")?>">
        <i class="fas fa-plus-circle"></i> Agregar un nuevo Tributo
    </a>

    <!-- Contenedor de la Tabla -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tabla de Candidatos</h5>
        </div>
        <div class="card-body">
            <table class="table table-hover table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Distrito</th>
                        <th>Edad</th>
                        <th>Sexo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($tributos as $tributo):?>

                <tr>
                    <td><?=$tributo["id"];?></td>
                    <td><?=$tributo["Nombre"];?></td>
                    <td><?=$tributo["Distrito"];?></td>
                    <td><?=$tributo["Edad"];?></td>
                    <td><?=$tributo["Sexo"];?></td>
                    <td>
                        <a href="<?=base_url("editar/".$tributo["id"]);?>"class="btn btn-info" type="button">Editar</a>
                        <a href="<?=base_url("borrar/".$tributo["id"]);?>"class="btn btn-danger" type="button">Borrar</a>

                        </td>
                </tr>

                <?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>
<?=$piedepag?>