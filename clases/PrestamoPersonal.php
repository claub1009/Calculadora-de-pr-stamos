<?php
require_once 'Prestamo.php';

class PrestamoPersonal extends Prestamo {
    public function getTipo(): string {
        return "personal";
    }
}

   