<?php
    require_once __DIR__ . "/../models/links.php";

    class linkController{
        public function listar(){
            $links = Link::obtenerTodos();
            require __DIR__ . "/../views/links/listar.php";
        }
        public function crearForm(){
            require __DIR__. "/../views/links/crear.php";
        }

        public function crear(){
            $titulo = $_POST["titulo"] ??  "";
            $link = $_POST["link"] ??  "";
            $liberacion = $_POST["liberacion"] ??  "";
            $estado = $_POST["estado"] ??  "1";

            Link::crear($titulo,$link,$liberacion,$estado);

            header("location:index.php?url=links/listar");
            exit;
        }
         public function editarForm(){
            $id=$_GET["id"] ?? 0;
            $links= Link::obtenerPorId($id);
            require __DIR__. "/../views/links/editar.php";
        }

        public function actualizar(){
            $id=$_POST["id"] ?? 0;
            $titulo = $_POST["titulo"] ??  "";
            $link = $_POST["link"] ??  "";
            $liberacion = $_POST["liberacion"] ??  "";
            $estado = $_POST["estado"] ??  "";

            Link::actualizar($id,$titulo,$link,$liberacion,$estado);

            header("location:index.php?url=links/listar");
            exit;
        }
        public function eliminar(){
            $id = $_GET["id"] ?? 0;
            Link::eliminar($id);

            header("location:index.php?url=links/listar");
            exit;

        }
    }


?>