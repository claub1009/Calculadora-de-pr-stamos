<?php
require_once 'ListaPrestamos.php';
require_once 'Prestamo.php';

class ColeccionPrestamos implements ListaPrestamos {
    private $prestamos = [];
    private $contador = 1; //empieza con el contador a 1 para nombrar al primer préstamo

    public function insertar_prestamo(Prestamo $prestamo) {
        $prestamo->setNombrePrestamo("Prestamo " . $this->contador);
        $prestamo->setFecha(new DateTime());
        $this->prestamos[] = $prestamo;
        $this->contador++; //Se incrementa el contador cada vez que se inserta un préstamo usando esta colección 
    }

    public function eliminar_prestamo(): Prestamo {
        return array_shift($this->prestamos); //se elimina el del principio
    }

    public function getPrestamos(): array {
        return $this->prestamos; //devuelve los préstamos sin ordenar
    }

    public function ordenar_por_cuota():array { //devuelve los préstamos ordenados por cuota
        $cuotas = [];
        $prestamosOrdenados = [];
    
    //Guardar las cuotas de cada préstamo en la misma posición una array de cuotas
    foreach ($this->prestamos as $i => $prestamo) {
        $cuotas[$i] = $prestamo->calcularCuota();
    }
    asort($cuotas); //ordenar las cuotas manteniendo los mismos índices que tenían originalmente

    //Mover los préstamos a prestamosOrdenados pero ordenando según aparece cada índice en cuotas 
    foreach ($cuotas as $i => $cuota) {
        $prestamosOrdenados[] = $this->prestamos[$i];
    }
    return $prestamosOrdenados;
    }
}
?>