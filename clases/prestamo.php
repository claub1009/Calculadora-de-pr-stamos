<?php
abstract class Prestamo {
    protected $capital;
    protected $interesAnual;
    protected $plazo;
    protected $fecha;
    protected $nombrePrestamo;
    protected $cuotaCalculada;

    public function __construct($capital, $interesAnual, $plazo) {
        $this->capital = $capital;
        $this->interesAnual = $interesAnual;
        $this->plazo = $plazo;
        $this->cuotaCalculada = $this->calcularCuota(); //se almacena la cuota calculada
    }

    public function getCuota(): float{
    return $this->cuotaCalculada;
}

//El nombre del préstamo y la fecha se añaden al agregar el préstamo a la colección
    public function setFecha(DateTime $fecha) {
        $this->fecha = $fecha;
    }

    public function setNombrePrestamo($nombre) {
        $this->nombrePrestamo = $nombre;
    }

    abstract public function getTipo(): string; //se implementa en las clases hijas

    public function imprimirFila() {
        //Se devuelve la fila de la tabla de un préstamo, la fecha se formatea para que pueda imprimirse
        return "<tr>
            <td>{$this->nombrePrestamo}</td>
            <td>{$this->getTipo()}</td>
            <td>{$this->capital}€</td>
            <td>{$this->plazo}</td>
            <td>{$this->fecha->format('d/m/Y')}</td> 
            <td>{$this->getCuota()}€</td>
        </tr>";
    }

    public function calcularCuota() {
        $r = ($this->interesAnual / 100) / 12; //se calcula la tasa mensual
        $n = $this->plazo * 12; //se calcula el plazo en meses
        return round(($this->capital * ($r * pow(1 + $r, $n))) / (pow(1 + $r, $n) - 1), 2);
        //se aplica la fórmula y se devuelve con dos decimales el resultado
    }
}

