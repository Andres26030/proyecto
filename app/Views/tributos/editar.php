<?=$cabecerapag?>
<h1> 📝 Formulario para editar un Tributo existente</h1> 

<?php if(session("mensaje")){?> 
    <div class="alert alert-danger" role="alert"> 
        <?php 
        echo session("mensaje"); 
        ?> 
    </div> 
    <?php 
    } 
    ?> 
    
<div class="card"> 
    <div class="card-body"> 
        <h5 class="card-title">Ingresar datos del tributo que quieras editar</h5> 
        <p class="card-text"> 

        <form method="post" action="<?=site_url("/actualizar")?>" enctype="multipart/form-data"> 

            <input type="hidden" name="id" value="<?=$tributo["id"]?>"> 

            <div class="form-group"> 
                <label for="nombre">Ingresa el nombre del tributo:</label> 
                <input id="nombre" value="<?=$tributo["Nombre"]?>" class="form-control" type="text" name="Nombre" placeholder="Ej: Andres García"> 
            </div> 
            
            <div class="form-group"> 
                <label for="distrito">Ingresa el distrito del tributo:</label> 
                <input id="distrito" value="<?=$tributo["Distrito"]?>" class="form-control" type="number" name="Distrito" placeholder="Ej: 12" min="1"> 
            </div> 
            
            <div class="form-group"> 
                <label for="edad">Ingresa la edad del tributo:</label> 
                <input id="edad" value="<?=$tributo["Edad"]?>" class="form-control" type="number" name="Edad" placeholder="Ej: 15" min="1"> 
            </div> 
            
            <div class="form-group"> 
                <label for="Sexo">Ingresa si el tributo es chica o chico:</label> 
                <select id="Sexo" class="form-control" name="Sexo" required>
                    <option value="" disabled <?=empty($tributo["Sexo"]) ? 'selected' : ''?>>Seleccione el sexo...</option>
                    <option value="Chico" <?=($tributo["Sexo"] == "Chico") ? 'selected' : ''?>>Chico</option>
                    <option value="Chica" <?=($tributo["Sexo"] == "Chica") ? 'selected' : ''?>>Chica</option>
                </select>
            </div> 

            <button class="btn btn-success" type="submit">Actualizar</button> 
          <a class="btn btn-info btn-lg shadow-sm" href="<?=base_url("/lista")?>">
    <i class="fas fa-arrow-left"></i> Regresar
</a>
            
        </form> 

        </p> 
    </div> 
</div> 

<?=$piedepag?>