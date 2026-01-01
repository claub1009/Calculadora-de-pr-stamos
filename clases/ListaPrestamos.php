<?php
interface ListaPrestamos {
    public function insertar_prestamo(Prestamo $prestamo);
    public function eliminar_prestamo(): Prestamo;
    public function ordenar_por_cuota(): array;
}
