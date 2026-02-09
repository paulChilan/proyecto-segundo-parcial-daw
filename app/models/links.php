<?php

    require_once __DIR__ . "/../../config/conexion.php";

    class Link{
         public static function obtenerTodos(){
            $conn = Conexion::conectar();

            $sql = "SELECT id, titulo, link,liberacion, estado FROM links";
            $resultado = $conn->query($sql);

            $links = [];

            if ($resultado->num_rows>0) {
                while ($fila= $resultado->fetch_assoc()) {
                    $links[]= $fila;                
                }
            }
            return $links;

        }
        public static function obtenerPorId($id){
             $conn = Conexion::conectar();
             $id = (int)$id;

             $sql = "SELECT id, titulo, link,liberacion, estado 
             FROM links WHERE id = $id LIMIT 1";
             $res = $conn->query($sql);

             return $res->fetch_assoc();
        }

        public static function crear($titulo,$link,$liberacion,$estado){
             $conn = Conexion::conectar();
            
             $titulo=$conn->real_escape_string($titulo);
             $link=$conn->real_escape_string($link);
             $liberacion=$conn->real_escape_string($liberacion);
             $estado=$conn->real_escape_string($estado);

             $sql = "INSERT INTO links (titulo, link, liberacion, estado) 
             VALUES ('$titulo','$link','$liberacion','$estado')";
    
             return $conn->query($sql);
             
        }

        public static function actualizar($id,$titulo,$link,$liberacion,$estado){
             $conn = Conexion::conectar();
             $id = (int)$id;

             $titulo=$conn->real_escape_string($titulo);
             $link=$conn->real_escape_string($link);
             $liberacion=$conn->real_escape_string($liberacion);
             $estado=$conn->real_escape_string($estado);

             $sql = "UPDATE links 
             SET titulo = '$titulo',link= '$link',liberacion= '$liberacion',estado = '$estado' 
             WHERE id=$id";
    
             return $conn->query($sql);

        }

        public static function eliminar($id){
             $conn = Conexion::conectar();
             $id = (int)$id;

             $sql = "DELETE FROM links WHERE id =$id";
            
             return $conn->query($sql);
        }

    }

?>