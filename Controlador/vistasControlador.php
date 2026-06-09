<?php
    require_once "./Config/server.php";
    require_once "./Modelo/vistasModelo.php";
    class vistasControlador extends vistasModelo{

        private static function decryption_view($string){
            $key = hash('sha256', SECRET_KEY);
            $iv = substr(hash('sha256', SECRET_IV), 0, 16);
            return openssl_decrypt(
                base64_decode(urldecode($string)),
                METHOD,
                $key,
                0,
                $iv
            );
        }
        public function obtener_plantilla_controlador(){
            return require_once "./Vista/Plantilla.php";
        }
        protected static function obtener_vistas_controlador(){
            if(isset($_GET['views'])){
                $view=self::decryption_view($_GET['views']);
                if($view===false || empty($view)){ $view=$_GET['views']; }
                $ruta=explode('/',$view);
                $respuesta = vistasModelo::obtener_vistas_modelo($ruta[0]);
            }else {
                $respuesta ="login";
            }
            return $respuesta;
        }
    }
?>