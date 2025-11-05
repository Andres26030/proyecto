<?=$cabecerapag?>
    <div class="container mt-4">

    
    <?php if(session("mensaje")){?> 
        <div class="alert alert-danger alert-dismissible fade show" role="alert"> 
            <?= session("mensaje") ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div> 
    <?php } ?>

    <!-- Contenedor principal del formulario-->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Formulario para agregar un nuevo Tributo</h5>
        </div>
        <div class="card-body">
            
            
            <form action="<?=site_url("/guardar")?>" method="post" enctype="multipart/form-data"> 
                

                <div class="form-group"> 
                    <label for="Nombre">Ingresa el nombre del tributo:</label> 
                    <input id="Nombre" value="<?=old("Nombre")?>" class="form-control" type="text" name="Nombre" placeholder="Ej: Katniss Everdeen" required> 
                </div> 
                
               
                <div class="form-group"> 
                    <label for="Distrito">Ingresa el distrito del tributo (Ej: 1 al 12):</label> 
                    <input id="Distrito" value="<?=old("Distrito")?>" class="form-control" type="number" name="Distrito" placeholder="Ej: 12" min="1" max="12" required> 
                </div> 
                
                
                <div class="form-group"> 
                    <label for="Edad">Ingresa la edad del tributo:</label> 
                    <input id="Edad" value="<?=old("Edad")?>" class="form-control" type="number" name="Edad" placeholder="Ej: 16" min="12" max="18" required> 
                </div> 
                
                
                <div class="form-group"> 
                    <label for="sexo">Ingresa si el tributo es chica o chico:</label> 
                    <select class="form-control" name="Sexo" id="Sexo" required>
                        <option value="">Selecciona...</option>
                        <option value="Chica" <?= old('Sexo') === 'Chica' ? 'selected' : '' ?>>Chica</option>
                        <option value="Chico" <?= old('Sexo') === 'Chico' ? 'selected' : '' ?>>Chico</option>
                    </select>
                </div> 

                <div class="d-flex justify-content-between mt-4">
                    <!-- Botón Guardar con estilo e icono -->
                    <button class="btn btn-success btn-lg shadow-sm" type="submit">
                        <i class="fas fa-save"></i> Guardar
                    </button> 
                    
                   <a class="btn btn-info btn-lg shadow-sm" href="<?=base_url("/lista")?>">
    <i class="fas fa-arrow-left"></i> Regresar
</a>
                        <i class="fas fa-arrow-left"></i> Regresar
                    </a> 
                </div>
                
            </form> 
        </div> 
    </div> 
</div> 


<?=$piedepag?>