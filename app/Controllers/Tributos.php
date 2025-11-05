<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\Tributo;

class Tributos extends Controller{

    public function index(){
        //llamo al modelo
        $tributo= new Tributo();
        //llamo los datos de la BD ordenados ascendente
        $datos["tributos"] = $tributo->orderBy("id", "ASC")->findAll();
        //Llamo la cabecera y pie de página para no codificar otra vez
        $datos["cabecerapag"]=view("template2/cabecerapag");
        $datos["piedepag"]=view("template2/piedepag");
        //Retorno mi vista con los datos de la BD
        return view("tributos/lista",$datos);

    }

    public function crear(){

        $tributo= new Tributo();

        $datos["cabecerapag"]=view("template2/cabecerapag");
        $datos["piedepag"]=view("template2/piedepag");
        //retorno la vista crear, pasándole los datos
        return view ("tributos/crear",$datos);

    }

    public function guardar(){

        $tributo= new Tributo();
        //valido que el usuario no ingrese datos vacíos o menos de 2 caracteres
        $validacion=$this->validate([
            "Nombre"=>"required|min_length[2]",
            "Distrito"=>"required|min_length[1]|max_length[2]",
            "Edad"=>"required|min_length[2]",
            "Sexo"=>"required|min_length[2]"
        ]);
            //verifico si la validación se hizo, si no, retorna mensaje de alerta manteniendo en el mismo enlace
        if(!$validacion){
            $session=session();
            $session->setFlashdata("mensaje","Revise la información suministrada ¡No pueden haber datos vacíos o con menos de 2 caracteres!");

            return redirect()->back()->withInput();
        }
        //Si la validación si se hizo, guardo los valores en los campos correspondientes
        $datos=[
            "Nombre"=>$this->request->getVar("Nombre"),
            "Distrito"=>$this->request->getVar("Distrito"),
            "Edad"=>$this->request->getVar("Edad"),
            "Sexo"=>$this->request->getVar("Sexo"),
        ];
    //A la variable de la clase del modelo, le inserto todos los datos ingresados, y se insertarán en la BD.
        $tributo->insert($datos);
        //Retorno a la lista de tributos nuevamente
        return $this->response->redirect(site_url("/lista"));     
    }

    public function borrar ($id=null){

        $tributo= new Tributo();
        //indico que tributo tomará el valor de id, justo en la posición del id solicitado.
        $datosTributo=$tributo->where("id",$id)->first();
        //elimino el id que coincide con la posición del id solicitado.
        $tributo->where("id",$id)->delete($id);
        //retorno otra vez a la lista de tributos, luego de eliminar.
        return $this->response->redirect(site_url("/lista"));
    }

    public function editar ($id=null){
        
        $tributo=new Tributo();
        
        $datos["tributo"]=$tributo->where("id",$id)->first();

        $datos["cabecerapag"]=view("template2/cabecerapag");
        $datos["piedepag"]=view("template2/piedepag");
        
        return view ("tributos/editar", $datos);

    }

    public function actualizar (){
        
        $tributo= new Tributo();
        //Tomo todos los valores correspondientes a cada campo y los meto en el array datos
        $datos=[
            "Nombre"=>$this->request->getVar("Nombre"),
            "Distrito"=>$this->request->getVar("Distrito"),
            "Edad"=>$this->request->getVar("Edad"),
            "Sexo"=>$this->request->getVar("Sexo"),
        ];
        $id= $this->request->getVar("id");
//Realizo la misma validación que en crear, para que no hayan campos vacíos o con menos de 2 caracteres
        $validacion=$this->validate([
            "Nombre"=>"required|min_length[2]",
            "Distrito"=>"required|min_length[1]|max_length[2]",
            "Edad"=>"required|min_length[2]",
            "Sexo"=>"required|min_length[2]"
        ]);
//Si se cumple la validación, salta el condicional y retorna la vista de la lista, si no, muestra mensaje de alerta pidiendo verificar datos.
        if(!$validacion){
            $session=session();
            $session->setFlashdata("mensaje","Revise la información suministrada ¡No pueden haber datos vacíos o con menos de 2 caracteres!");

            return redirect()->back()->withInput();
        }

        $tributo->update($id,$datos);

        return $this->response->redirect(site_url("/lista"));

    }

}