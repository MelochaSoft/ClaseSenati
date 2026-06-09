<?php
    class vistasModelo{
        protected static function obtener_vistas_modelo($vistas){
            $listaPermitida=["home", "client-list", "client-search", "client-update", "item-list", "item-new", "item-search", "item-update", "categorias-list", "categorias-new", "pedidos-list", "pedidos-search", "pagos-list", "reservas-list", "reservas-update", "proveedor-list", "proveedor-new", "proveedor-update", "compras-list", "compras-new", "company"];
            if(in_array($vistas, $listaPermitida)){
                if(is_file("./Vista/contenidos/".$vistas."-view.php")){
                    $contenido="./Vista/contenidos/".$vistas."-view.php";
                }else {
                    $contenido="404";
                }
            }elseif($vistas=="login" || $vistas=="index"){
                $contenido="login";
            }else{
                $contenido="404";
            }
            return $contenido;
        }
    }
?>