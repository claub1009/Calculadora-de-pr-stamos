<?php
require_once 'Prestamo.php';

class PrestamoHipotecario extends Prestamo {
    public function getTipo(): string {
        return "hipotecario";
    }
}

